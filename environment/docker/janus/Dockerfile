ARG IMG_PREFIX
FROM ${IMG_PREFIX}/janus-${IMG_PREFIX}:latest

USER root
ENV DEBIAN_FRONTEND=noninteractive
ENV TZ=Europe/Budapest

RUN apt-get update && apt-get install -y \
    git \
    wget \
    libgl1-mesa-glx \
    libglib2.0-0 \
    tzdata \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app

COPY docker/janus/requirements.txt /app/
RUN pip install --no-cache-dir -r requirements.txt

COPY docker/janus/app.py /app/
COPY docker/janus/wsgi.py /app/

RUN mkdir -p /app/storage

EXPOSE 5000

CMD ["gunicorn", "--bind", "0.0.0.0:5000", "--timeout", "300", "--workers", "1", "wsgi:app"]
