{{-- This area will display the chat messages --}}
{{-- Needs dynamic population via JS/AJAX or Livewire --}}
<div id="chat-output-area">
    {{-- Loading spinner (initially hidden) --}}
    <div id="chat-loading-spinner" class="position-absolute top-50 start-50 translate-middle" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
    {{-- Example Messages --}}
    <div class="mb-2">
        <span class="badge bg-secondary">AI (Stylist)</span>
        <div class="p-2 rounded bg-light d-inline-block">
            Hello! How can I assist you with your style today? Feel free to ask anything or upload an image (if you are logged in).
        </div>
    </div>
    {{-- <div class="mb-2 text-end">
          <span class="badge bg-primary">You</span>
          <div class="p-2 rounded bg-primary-subtle d-inline-block">
              Hi! I need help finding an outfit.
          </div>
     </div> --}}
    {{-- More messages would be added here dynamically --}}
    <p class="text-muted small text-center mt-3">Conversation will appear here...</p>
</div>
