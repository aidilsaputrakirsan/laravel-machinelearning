"""
ML Service - FastAPI Application
Provides image classification and sentiment analysis endpoints
"""

import time
from fastapi import FastAPI, File, UploadFile, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from typing import List, Dict, Any

from .ml_models import ImageClassifier, SentimentAnalyzer

# Initialize FastAPI app
app = FastAPI(
    title="ML Classification Service",
    description="Machine Learning microservice for image classification and sentiment analysis",
    version="1.0.0"
)

# Add CORS middleware
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Initialize ML models (lazy loading)
image_classifier: ImageClassifier = None
sentiment_analyzer: SentimentAnalyzer = None


@app.on_event("startup")
async def load_models():
    """Load ML models on startup"""
    global image_classifier, sentiment_analyzer
    print("Loading ML models...")

    image_classifier = ImageClassifier()
    sentiment_analyzer = SentimentAnalyzer()

    print("ML models loaded successfully!")


# Request/Response models
class SentimentRequest(BaseModel):
    text: str


class PredictionResult(BaseModel):
    label: str
    confidence: float


class ImageClassificationResponse(BaseModel):
    predictions: List[PredictionResult]
    processing_time: float


class SentimentResponse(BaseModel):
    sentiment: str
    confidence: float
    scores: Dict[str, float]
    processing_time: float


class HealthResponse(BaseModel):
    status: str
    models_loaded: bool
    version: str


class ModelsInfoResponse(BaseModel):
    image_classifier: Dict[str, Any]
    sentiment_analyzer: Dict[str, Any]


# Endpoints
@app.get("/health", response_model=HealthResponse)
async def health_check():
    """Health check endpoint"""
    models_loaded = image_classifier is not None and sentiment_analyzer is not None
    return HealthResponse(
        status="healthy" if models_loaded else "loading",
        models_loaded=models_loaded,
        version="1.0.0"
    )


@app.get("/models", response_model=ModelsInfoResponse)
async def get_models_info():
    """Get information about loaded models"""
    return ModelsInfoResponse(
        image_classifier={
            "name": "MobileNetV2",
            "type": "Image Classification",
            "num_classes": 1000,
            "input_size": "224x224",
            "pretrained": "ImageNet"
        },
        sentiment_analyzer={
            "name": "DistilBERT",
            "type": "Sentiment Analysis",
            "labels": ["Negative", "Positive"],
            "max_length": 512
        }
    )


@app.post("/predict/image", response_model=ImageClassificationResponse)
async def predict_image(file: UploadFile = File(...)):
    """
    Classify an uploaded image

    - Accepts: JPEG, PNG, GIF, WebP images
    - Returns: Top 5 predictions with confidence scores
    """
    # Validate file type
    allowed_types = ["image/jpeg", "image/png", "image/gif", "image/webp"]
    if file.content_type not in allowed_types:
        raise HTTPException(
            status_code=400,
            detail=f"Invalid file type. Allowed types: {', '.join(allowed_types)}"
        )

    # Check if model is loaded
    if image_classifier is None:
        raise HTTPException(
            status_code=503,
            detail="Image classifier model is still loading. Please try again."
        )

    try:
        start_time = time.time()

        # Read image bytes
        image_bytes = await file.read()

        # Get predictions
        predictions = image_classifier.predict(image_bytes)

        processing_time = time.time() - start_time

        return ImageClassificationResponse(
            predictions=[
                PredictionResult(label=p["label"], confidence=p["confidence"])
                for p in predictions
            ],
            processing_time=processing_time
        )

    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail=f"Error processing image: {str(e)}"
        )


@app.post("/predict/sentiment", response_model=SentimentResponse)
async def predict_sentiment(request: SentimentRequest):
    """
    Analyze sentiment of text

    - Accepts: Text string (3-5000 characters)
    - Returns: Sentiment (Positive/Negative) with confidence scores
    """
    # Validate text length
    if len(request.text) < 3:
        raise HTTPException(
            status_code=400,
            detail="Text must be at least 3 characters long"
        )

    if len(request.text) > 5000:
        raise HTTPException(
            status_code=400,
            detail="Text must be less than 5000 characters"
        )

    # Check if model is loaded
    if sentiment_analyzer is None:
        raise HTTPException(
            status_code=503,
            detail="Sentiment analyzer model is still loading. Please try again."
        )

    try:
        start_time = time.time()

        # Get prediction
        result = sentiment_analyzer.predict(request.text)

        processing_time = time.time() - start_time

        return SentimentResponse(
            sentiment=result["sentiment"],
            confidence=result["confidence"],
            scores=result["scores"],
            processing_time=processing_time
        )

    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail=f"Error analyzing sentiment: {str(e)}"
        )


if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8001)
