# Laravel + ML Microservice

A full-stack application demonstrating Laravel + Blade integration with a Python ML microservice using Docker.

## 🚀 Features

- **Image Classification**: Upload images and get predictions from 1000+ categories using MobileNetV2
- **Sentiment Analysis**: Analyze text sentiment (Positive/Negative) using DistilBERT
- **Microservice Architecture**: Laravel frontend communicates with Python ML service via HTTP
- **Docker Compose**: One-command deployment for the entire stack
- **Modern UI**: Clean, responsive Blade templates with Tailwind CSS

## 📋 Tech Stack

| Component | Technology |
|-----------|------------|
| Frontend | Laravel 10 + Blade |
| ML Service | Python 3.10 + FastAPI |
| Image Classification | PyTorch + MobileNetV2 (ImageNet) |
| Sentiment Analysis | Transformers + DistilBERT |
| Containerization | Docker + Docker Compose |
| Styling | Tailwind CSS (CDN) |

## 📁 Project Structure

```
laravel-machinelearning/
├── docker-compose.yml          # Docker orchestration
├── README.md                   # This file
├── .gitignore                  # Root gitignore
│
├── laravel-app/                # Laravel Application
│   ├── app/
│   │   ├── Http/Controllers/   # Controllers
│   │   │   └── ClassificationController.php
│   │   ├── Services/           # Service classes
│   │   │   └── MLService.php   # ML API client
│   │   └── Providers/          # Service providers
│   ├── config/                 # Configuration files
│   ├── resources/views/        # Blade templates
│   │   ├── layouts/app.blade.php
│   │   └── classification/
│   │       ├── index.blade.php
│   │       └── result.blade.php
│   ├── routes/web.php          # Web routes
│   ├── docker/                 # Docker configs
│   ├── Dockerfile
│   └── composer.json
│
└── ml-service/                 # Python ML Service
    ├── app/
    │   ├── main.py             # FastAPI application
    │   └── ml_models.py        # ML model classes
    ├── models/                 # Model cache directory
    ├── requirements.txt        # Python dependencies
    └── Dockerfile
```

## 🐳 Quick Start with Docker

### Prerequisites

- Docker Desktop installed and running
- At least 4GB RAM allocated to Docker
- Ports 8000 and 8001 available

### Run the Application

```bash
# Clone or navigate to the project
cd laravel-machinelearning

# Build and start all services
docker-compose up --build

# Or run in detached mode
docker-compose up -d --build
```

### First Run Notes

⚠️ **First startup takes 2-5 minutes** because:
1. ML models are downloaded on first run (~500MB)
2. PHP dependencies are installed
3. Docker images are built

### Access the Application

| Service | URL |
|---------|-----|
| Laravel App | http://localhost:8000 |
| ML Service API | http://localhost:8001 |
| API Docs (Swagger) | http://localhost:8001/docs |

## 📸 Usage

### Image Classification

1. Open http://localhost:8000
2. Drag & drop or click to upload an image
3. Click "Classify Image"
4. View top 5 predictions with confidence scores

**Supported formats**: JPEG, PNG, GIF, WebP (max 10MB)

### Sentiment Analysis

1. Open http://localhost:8000
2. Enter text in the sentiment analysis box
3. Click "Analyze Sentiment"
4. View sentiment result (Positive/Negative) with confidence

## 🔧 Development

### Local Development (Without Docker)

#### Laravel App

```bash
cd laravel-app

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Create storage link
php artisan storage:link

# Set ML service URL (local Python server)
# Edit .env: ML_SERVICE_URL=http://localhost:8001

# Start development server
php artisan serve
```

#### ML Service

```bash
cd ml-service

# Create virtual environment
python -m venv venv

# Activate (Windows)
venv\Scripts\activate

# Activate (Linux/Mac)
source venv/bin/activate

# Install dependencies
pip install -r requirements.txt

# Start server
uvicorn app.main:app --host 0.0.0.0 --port 8001 --reload
```

### Useful Commands

```bash
# View logs
docker-compose logs -f

# View specific service logs
docker-compose logs -f ml-service
docker-compose logs -f laravel-app

# Restart services
docker-compose restart

# Stop all services
docker-compose down

# Stop and remove volumes (clean start)
docker-compose down -v

# Rebuild specific service
docker-compose up --build ml-service
```

## 🌐 API Endpoints

### ML Service API

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/health` | Health check |
| GET | `/models` | Get model information |
| GET | `/docs` | Swagger API documentation |
| POST | `/predict/image` | Image classification |
| POST | `/predict/sentiment` | Sentiment analysis |

### Example API Calls

```bash
# Health check
curl http://localhost:8001/health

# Image classification
curl -X POST "http://localhost:8001/predict/image" \
  -H "Content-Type: multipart/form-data" \
  -F "file=@/path/to/image.jpg"

# Sentiment analysis
curl -X POST "http://localhost:8001/predict/sentiment" \
  -H "Content-Type: application/json" \
  -d '{"text": "I love this product! It works great."}'
```

## ⚙️ Configuration

### Environment Variables

#### Laravel App (.env)
```env
ML_SERVICE_URL=http://ml-service:8001  # Use 'ml-service' for Docker
ML_SERVICE_TIMEOUT=30                   # Request timeout in seconds
```

#### ML Service
```env
PYTHONUNBUFFERED=1
TRANSFORMERS_CACHE=/app/models/transformers
TORCH_HOME=/app/models/torch
```

## 🧪 Testing

### Test ML Service

```bash
# Check if service is running
curl http://localhost:8001/health

# Expected response:
# {"status":"healthy","models_loaded":true,"version":"1.0.0"}
```

### Test Laravel Integration

```bash
# Check Laravel health
curl http://localhost:8000/api/health

# Expected response:
# {"status":"healthy","data":{...}}
```

## 🔍 Troubleshooting

### Common Issues

**1. ML Service not responding**
```bash
# Check if container is running
docker-compose ps

# Check ML service logs
docker-compose logs ml-service
```

**2. Out of memory errors**
- Increase Docker memory to 4GB+ in Docker Desktop settings
- Models require ~2GB RAM

**3. Slow first request**
- First request downloads models (~500MB)
- Subsequent requests are fast

**4. Port already in use**
```bash
# Find and kill process using port
netstat -ano | findstr :8000
taskkill /PID <PID> /F
```

**5. Permission errors on Linux**
```bash
# Fix storage permissions
chmod -R 775 laravel-app/storage
chmod -R 775 laravel-app/bootstrap/cache
```

## 📊 Model Information

### MobileNetV2 (Image Classification)
- **Pre-trained on**: ImageNet (1.2M images, 1000 classes)
- **Input size**: 224x224 pixels
- **Examples**: cats, dogs, cars, furniture, food, etc.

### DistilBERT (Sentiment Analysis)
- **Fine-tuned on**: SST-2 (Stanford Sentiment Treebank)
- **Output**: Binary classification (Positive/Negative)
- **Max length**: 512 tokens

## 📝 License

MIT License - feel free to use this project for learning and development.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Open a Pull Request

---

Built with ❤️ using Laravel, FastAPI, and PyTorch
