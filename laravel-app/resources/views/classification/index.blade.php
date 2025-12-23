@extends('layouts.app')

@section('title', 'Classification')

@section('content')
<div class="space-y-8">
    <!-- Hero Section -->
    <div class="text-center">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">ML Classification Service</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Upload an image for classification or enter text for sentiment analysis.
            Powered by pre-trained machine learning models.
        </p>
    </div>

    <!-- Service Status Card -->
    @if(isset($serviceStatus))
    <div class="bg-white rounded-lg card-shadow p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Service Status</h2>
        <div class="flex items-center space-x-4">
            @if($serviceStatus['status'] === 'healthy')
                <span class="flex items-center text-green-600">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    ML Service is running
                </span>
            @else
                <span class="flex items-center text-red-600">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    ML Service is offline
                </span>
            @endif
        </div>

        @if(isset($modelsInfo))
        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 rounded p-4">
                <h3 class="font-medium text-gray-700">Image Classification</h3>
                <p class="text-sm text-gray-500">Model: {{ $modelsInfo['image_classifier']['name'] ?? 'MobileNetV2' }}</p>
                <p class="text-sm text-gray-500">Classes: {{ $modelsInfo['image_classifier']['num_classes'] ?? '1000' }} categories</p>
            </div>
            <div class="bg-gray-50 rounded p-4">
                <h3 class="font-medium text-gray-700">Sentiment Analysis</h3>
                <p class="text-sm text-gray-500">Model: {{ $modelsInfo['sentiment_analyzer']['name'] ?? 'DistilBERT' }}</p>
                <p class="text-sm text-gray-500">Type: {{ $modelsInfo['sentiment_analyzer']['type'] ?? 'Binary Classification' }}</p>
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Classification Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Image Classification Card -->
        <div class="bg-white rounded-lg card-shadow overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
                <h2 class="text-xl font-semibold text-white flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Image Classification
                </h2>
                <p class="text-blue-100 text-sm mt-1">Classify images into 1000+ categories</p>
            </div>
            <form action="{{ route('classification.image') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <div class="upload-zone rounded-lg p-8 text-center cursor-pointer" id="image-upload-zone">
                    <input type="file" name="image" id="image-input" accept="image/*" class="hidden" required>
                    <div id="upload-placeholder">
                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <p class="mt-2 text-gray-600">Drag & drop an image or click to browse</p>
                        <p class="text-sm text-gray-400 mt-1">Supports: JPEG, PNG, GIF, WebP (max 10MB)</p>
                    </div>
                    <div id="image-preview" class="hidden">
                        <img id="preview-img" src="" alt="Preview" class="max-h-48 mx-auto rounded">
                        <p id="file-name" class="mt-2 text-gray-600"></p>
                    </div>
                </div>
                <button type="submit"
                        class="mt-4 w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-3 px-4 rounded-lg font-medium hover:from-blue-600 hover:to-indigo-700 transition-all duration-200 flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    Classify Image
                </button>
            </form>
        </div>

        <!-- Sentiment Analysis Card -->
        <div class="bg-white rounded-lg card-shadow overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500 to-pink-600 px-6 py-4">
                <h2 class="text-xl font-semibold text-white flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                    Sentiment Analysis
                </h2>
                <p class="text-purple-100 text-sm mt-1">Analyze the sentiment of any text</p>
            </div>
            <form action="{{ route('classification.sentiment') }}" method="POST" class="p-6">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="text" class="block text-sm font-medium text-gray-700 mb-2">Enter your text</label>
                        <textarea name="text" id="text" rows="6"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                                  placeholder="Type or paste any text here to analyze its sentiment..."
                                  required minlength="3" maxlength="5000">{{ old('text') }}</textarea>
                        <p class="text-sm text-gray-400 mt-1">
                            <span id="char-count">0</span> / 5000 characters
                        </p>
                    </div>
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-purple-500 to-pink-600 text-white py-3 px-4 rounded-lg font-medium hover:from-purple-600 hover:to-pink-700 transition-all duration-200 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        Analyze Sentiment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Info Section -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-blue-800 mb-2">How it works</h3>
        <ul class="text-blue-700 space-y-2">
            <li class="flex items-start">
                <svg class="w-5 h-5 mr-2 mt-0.5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span><strong>Image Classification:</strong> Uses MobileNetV2 pre-trained on ImageNet to recognize 1000+ object categories</span>
            </li>
            <li class="flex items-start">
                <svg class="w-5 h-5 mr-2 mt-0.5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span><strong>Sentiment Analysis:</strong> Uses DistilBERT fine-tuned for sentiment classification (Positive/Negative)</span>
            </li>
            <li class="flex items-start">
                <svg class="w-5 h-5 mr-2 mt-0.5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span><strong>Architecture:</strong> Laravel frontend communicates with Python FastAPI ML service via HTTP</span>
            </li>
        </ul>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Image upload handling
    const uploadZone = document.getElementById('image-upload-zone');
    const imageInput = document.getElementById('image-input');
    const uploadPlaceholder = document.getElementById('upload-placeholder');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const fileName = document.getElementById('file-name');

    uploadZone.addEventListener('click', () => imageInput.click());

    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    });

    uploadZone.addEventListener('dragleave', () => {
        uploadZone.classList.remove('dragover');
    });

    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            imageInput.files = e.dataTransfer.files;
            handleFileSelect(e.dataTransfer.files[0]);
        }
    });

    imageInput.addEventListener('change', (e) => {
        if (e.target.files.length) {
            handleFileSelect(e.target.files[0]);
        }
    });

    function handleFileSelect(file) {
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                fileName.textContent = file.name;
                uploadPlaceholder.classList.add('hidden');
                imagePreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    // Character counter for sentiment analysis
    const textArea = document.getElementById('text');
    const charCount = document.getElementById('char-count');

    textArea.addEventListener('input', () => {
        charCount.textContent = textArea.value.length;
    });
</script>
@endpush
