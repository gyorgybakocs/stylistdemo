from flask import Flask, request, jsonify
import torch
import numpy as np
import os
import logging
import time
from PIL import Image
import sys

# Add Janus repo path to Python path
sys.path.append('/app/janus')

# Imports from Janus package
from transformers import AutoConfig, AutoModelForCausalLM
from janus.models import MultiModalityCausalLM, VLChatProcessor

# Configure logging
logging.basicConfig(
    level=logging.INFO,
    format="%(asctime)s - %(name)s - %(levelname)s - %(message)s",
    handlers=[logging.StreamHandler()]
)
logger = logging.getLogger(__name__)

app = Flask(__name__)

# Configure model path and environment variables
MODEL_PATH = os.environ.get("MODEL_PATH", "deepseek-ai/Janus-Pro-7B")
STORAGE_PATH = os.environ.get("STORAGE_PATH", "/app/storage")
DEEPSEEK_API_KEY = os.environ.get("DEEPSEEK_API_KEY", "")

# Create storage directory if it doesn't exist
os.makedirs(STORAGE_PATH, exist_ok=True)

# Set DeepSeek API key if available
if DEEPSEEK_API_KEY:
    os.environ["DEEPSEEK_API_KEY"] = DEEPSEEK_API_KEY
    logger.info("DeepSeek API key configured")

# Global variables for the model
vl_gpt = None
vl_chat_processor = None
tokenizer = None
cuda_device = None

def load_model():
    """Load the Janus Pro model"""
    global vl_gpt, vl_chat_processor, tokenizer, cuda_device

    logger.info(f"Loading model: {MODEL_PATH}")

    try:
        # Load model configuration
        config = AutoConfig.from_pretrained(MODEL_PATH)
        language_config = config.language_config
        language_config._attn_implementation = 'eager'

        # Load model
        vl_gpt = AutoModelForCausalLM.from_pretrained(
            MODEL_PATH,
            language_config=language_config,
            trust_remote_code=True
        )

        # Use GPU or CPU
        cuda_device = 'cuda' if torch.cuda.is_available() else 'cpu'
        if torch.cuda.is_available():
            logger.info("CUDA available, using GPU")
            vl_gpt = vl_gpt.to(torch.bfloat16).cuda()
        else:
            logger.info("CUDA not available, using CPU (this will be slower)")
            vl_gpt = vl_gpt.to(torch.float32)  # float32 may be more stable on CPU
            # Optionally optimize memory usage for CPU
            logger.info("Optimizing model memory usage for CPU...")

        # Load processor and tokenizer
        vl_chat_processor = VLChatProcessor.from_pretrained(MODEL_PATH)
        tokenizer = vl_chat_processor.tokenizer

        logger.info("Model loaded successfully")
        return True
    except Exception as e:
        logger.error(f"Error loading model: {str(e)}")
        return False

@torch.inference_mode()
def multimodal_understanding(image_path, question, seed=42, top_p=0.95, temperature=0.1):
    """
    Process image analysis with Janus Pro model

    Args:
        image_path: Path to the image to analyze
        question: Question about the image
        seed: Random seed value
        top_p: Top-p sampling value
        temperature: Temperature for generation

    Returns:
        Model's response as a string
    """
    # Clear CUDA cache
    if torch.cuda.is_available():
        torch.cuda.empty_cache()

    # Set seed
    torch.manual_seed(seed)
    np.random.seed(seed)
    if torch.cuda.is_available():
        torch.cuda.manual_seed(seed)

    # Load image
    try:
        image = Image.open(image_path)
        logger.info(f"Image loaded: {image_path}, size: {image.size}")
    except Exception as e:
        logger.error(f"Error loading image: {str(e)}")
        return f"Error loading image: {str(e)}"

    # Prepare conversation
    conversation = [
        {
            "role": "<|User|>",
            "content": f"<image_placeholder>\n{question}",
            "images": [image_path],
        },
        {"role": "<|Assistant|>", "content": ""},
    ]

    # Prepare inputs
    pil_images = [image]
    prepare_inputs = vl_chat_processor(
        conversations=conversation,
        images=pil_images,
        force_batchify=True
    ).to(cuda_device, dtype=torch.bfloat16 if torch.cuda.is_available() else torch.float32)

    # Prepare embeddings
    inputs_embeds = vl_gpt.prepare_inputs_embeds(**prepare_inputs)

    # Generate response
    outputs = vl_gpt.language_model.generate(
        inputs_embeds=inputs_embeds,
        attention_mask=prepare_inputs.attention_mask,
        pad_token_id=tokenizer.eos_token_id,
        bos_token_id=tokenizer.bos_token_id,
        eos_token_id=tokenizer.eos_token_id,
        max_new_tokens=512,
        do_sample=False if temperature == 0 else True,
        use_cache=True,
        temperature=temperature,
        top_p=top_p,
    )

    # Decode result
    answer = tokenizer.decode(outputs[0].cpu().tolist(), skip_special_tokens=True)
    return answer

@app.route('/health', methods=['GET'])
def health_check():
    """Check if the API is working"""
    if vl_gpt is None:
        model_loaded = False
    else:
        model_loaded = True

    return jsonify({
        "status": "ok",
        "model": MODEL_PATH,
        "model_loaded": model_loaded,
        "gpu_available": torch.cuda.is_available(),
        "storage_path": STORAGE_PATH
    })

@app.route('/analyze', methods=['POST'])
def analyze_image():
    """
    Image analysis API endpoint

    Expected JSON format:
    {
        "image_id": "image_filename.jpg",
        "question": "What can you see in this image?",
        "params": {
            "seed": 42,
            "top_p": 0.95,
            "temperature": 0.1
        }
    }
    """
    # Check if model is loaded
    if vl_gpt is None:
        logger.warning("Model not loaded, loading now...")
        if not load_model():
            return jsonify({"error": "Failed to load the model"}), 500

    start_time = time.time()

    try:
        data = request.get_json()

        if not data or 'image_id' not in data or 'question' not in data:
            return jsonify({"error": "Missing parameters: image_id and question are required"}), 400

        image_id = data['image_id']
        question = data['question']

        # Parameters (optional)
        params = data.get('params', {})
        seed = params.get('seed', 42)
        top_p = params.get('top_p', 0.95)
        temperature = params.get('temperature', 0.1)

        # Image path in storage directory
        image_path = os.path.join(STORAGE_PATH, image_id)

        if not os.path.exists(image_path):
            return jsonify({"error": f"Image not found: {image_id}"}), 404

        # Analyze image
        logger.info(f"Analyzing image: {image_id}, question: {question}")
        answer = multimodal_understanding(
            image_path=image_path,
            question=question,
            seed=seed,
            top_p=top_p,
            temperature=temperature
        )

        processing_time = time.time() - start_time

        return jsonify({
            "image_id": image_id,
            "question": question,
            "answer": answer,
            "processing_time": processing_time
        })

    except Exception as e:
        logger.exception(f"Error during analysis: {str(e)}")
        return jsonify({"error": str(e)}), 500

if __name__ == '__main__':
    # Load model
    load_model()

    # Start Flask application
    port = int(os.environ.get("PORT", 5000))
    app.run(host='0.0.0.0', port=port)
    