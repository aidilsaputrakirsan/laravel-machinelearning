"""
ML Models - Image Classification and Sentiment Analysis
Uses pre-trained models from PyTorch and Hugging Face Transformers
"""

import io
from typing import List, Dict
from PIL import Image
import torch
from torchvision import transforms, models
from transformers import AutoTokenizer, AutoModelForSequenceClassification
import torch.nn.functional as F


class ImageClassifier:
    """
    Image classification using MobileNetV2 pre-trained on ImageNet
    Lightweight model suitable for production use
    """

    def __init__(self):
        print("Loading MobileNetV2 model...")

        # Load pre-trained MobileNetV2
        self.model = models.mobilenet_v2(weights=models.MobileNet_V2_Weights.IMAGENET1K_V1)
        self.model.eval()

        # Move to GPU if available
        self.device = torch.device("cuda" if torch.cuda.is_available() else "cpu")
        self.model = self.model.to(self.device)

        # Image preprocessing pipeline
        self.transform = transforms.Compose([
            transforms.Resize(256),
            transforms.CenterCrop(224),
            transforms.ToTensor(),
            transforms.Normalize(
                mean=[0.485, 0.456, 0.406],
                std=[0.229, 0.224, 0.225]
            )
        ])

        # Load ImageNet class labels
        self.labels = self._load_imagenet_labels()

        print(f"MobileNetV2 loaded successfully on {self.device}")

    def _load_imagenet_labels(self) -> List[str]:
        """Load ImageNet class labels"""
        # ImageNet 1000 class labels (simplified version with common labels)
        # Full list: https://raw.githubusercontent.com/pytorch/hub/master/imagenet_classes.txt
        labels_url = "https://raw.githubusercontent.com/pytorch/hub/master/imagenet_classes.txt"

        try:
            import urllib.request
            with urllib.request.urlopen(labels_url) as f:
                labels = [line.decode('utf-8').strip() for line in f.readlines()]
            return labels
        except Exception:
            # Fallback: return generic labels
            return [f"class_{i}" for i in range(1000)]

    def predict(self, image_bytes: bytes, top_k: int = 5) -> List[Dict]:
        """
        Classify an image and return top-k predictions

        Args:
            image_bytes: Raw image bytes
            top_k: Number of top predictions to return

        Returns:
            List of predictions with label and confidence
        """
        # Load and preprocess image
        image = Image.open(io.BytesIO(image_bytes)).convert("RGB")
        input_tensor = self.transform(image).unsqueeze(0).to(self.device)

        # Run inference
        with torch.no_grad():
            outputs = self.model(input_tensor)
            probabilities = F.softmax(outputs[0], dim=0)

        # Get top-k predictions
        top_probs, top_indices = torch.topk(probabilities, top_k)

        predictions = []
        for prob, idx in zip(top_probs.cpu().numpy(), top_indices.cpu().numpy()):
            predictions.append({
                "label": self.labels[idx] if idx < len(self.labels) else f"class_{idx}",
                "confidence": float(prob)
            })

        return predictions


class SentimentAnalyzer:
    """
    Sentiment analysis using DistilBERT fine-tuned on SST-2
    Fast and accurate sentiment classification
    """

    def __init__(self):
        print("Loading DistilBERT sentiment model...")

        # Use a pre-trained sentiment analysis model
        model_name = "distilbert-base-uncased-finetuned-sst-2-english"

        self.tokenizer = AutoTokenizer.from_pretrained(model_name)
        self.model = AutoModelForSequenceClassification.from_pretrained(model_name)
        self.model.eval()

        # Move to GPU if available
        self.device = torch.device("cuda" if torch.cuda.is_available() else "cpu")
        self.model = self.model.to(self.device)

        # Label mapping
        self.labels = ["Negative", "Positive"]

        print(f"DistilBERT loaded successfully on {self.device}")

    def predict(self, text: str) -> Dict:
        """
        Analyze sentiment of text

        Args:
            text: Input text string

        Returns:
            Dictionary with sentiment, confidence, and scores
        """
        # Tokenize input
        inputs = self.tokenizer(
            text,
            return_tensors="pt",
            truncation=True,
            max_length=512,
            padding=True
        ).to(self.device)

        # Run inference
        with torch.no_grad():
            outputs = self.model(**inputs)
            probabilities = F.softmax(outputs.logits[0], dim=0)

        # Get prediction
        predicted_idx = torch.argmax(probabilities).item()
        confidence = probabilities[predicted_idx].item()

        # Build scores dictionary
        scores = {
            label.lower(): float(prob)
            for label, prob in zip(self.labels, probabilities.cpu().numpy())
        }

        return {
            "sentiment": self.labels[predicted_idx],
            "confidence": confidence,
            "scores": scores
        }
