@extends('layouts.app')

@section('title', 'Classification Result')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Back Button -->
    <a href="{{ route('classification.index') }}"
       class="inline-flex items-center text-gray-600 hover:text-gray-800 transition-colors">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Classification
    </a>

    @if($type === 'image')
        <!-- Image Classification Result -->
        <div class="bg-white rounded-lg card-shadow overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
                <h1 class="text-2xl font-bold text-white">Image Classification Result</h1>
            </div>

            <div class="p-6">
                <!-- Uploaded Image -->
                <div class="mb-8 text-center">
                    <img src="{{ $imageUrl }}" alt="Uploaded image"
                         class="max-h-80 mx-auto rounded-lg shadow-md">
                </div>

                <!-- Top Predictions -->
                <div class="space-y-6">
                    <h2 class="text-xl font-semibold text-gray-800">Top Predictions</h2>

                    @foreach($result['predictions'] as $index => $prediction)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium text-gray-800">
                                    {{ $index + 1 }}. {{ $prediction['label'] }}
                                </span>
                                <span class="text-lg font-bold {{ $index === 0 ? 'text-green-600' : 'text-gray-600' }}">
                                    {{ number_format($prediction['confidence'] * 100, 1) }}%
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="confidence-bar h-3 rounded-full {{ $index === 0 ? 'bg-gradient-to-r from-green-400 to-green-600' : 'bg-gradient-to-r from-blue-400 to-blue-600' }}"
                                     style="width: {{ $prediction['confidence'] * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Processing Info -->
                @if(isset($result['processing_time']))
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <p class="text-sm text-gray-500">
                        Processing time: {{ number_format($result['processing_time'] * 1000, 0) }}ms
                    </p>
                </div>
                @endif
            </div>
        </div>

    @elseif($type === 'sentiment')
        <!-- Sentiment Analysis Result -->
        <div class="bg-white rounded-lg card-shadow overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500 to-pink-600 px-6 py-4">
                <h1 class="text-2xl font-bold text-white">Sentiment Analysis Result</h1>
            </div>

            <div class="p-6">
                <!-- Input Text -->
                <div class="mb-8">
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Analyzed Text</h3>
                    <div class="bg-gray-50 rounded-lg p-4 text-gray-700 italic">
                        "{{ Str::limit($inputText, 500) }}"
                    </div>
                </div>

                <!-- Sentiment Result -->
                <div class="text-center py-8">
                    @php
                        $sentiment = $result['sentiment'] ?? 'neutral';
                        $isPositive = strtolower($sentiment) === 'positive';
                        $isNegative = strtolower($sentiment) === 'negative';
                    @endphp

                    <div class="inline-flex items-center justify-center w-24 h-24 rounded-full mb-4
                        {{ $isPositive ? 'bg-green-100' : ($isNegative ? 'bg-red-100' : 'bg-gray-100') }}">
                        @if($isPositive)
                            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @elseif($isNegative)
                            <svg class="w-12 h-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @else
                            <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @endif
                    </div>

                    <h2 class="text-3xl font-bold mb-2
                        {{ $isPositive ? 'text-green-600' : ($isNegative ? 'text-red-600' : 'text-gray-600') }}">
                        {{ ucfirst($sentiment) }}
                    </h2>

                    <p class="text-xl text-gray-600">
                        Confidence: <span class="font-bold">{{ number_format(($result['confidence'] ?? 0) * 100, 1) }}%</span>
                    </p>
                </div>

                <!-- Confidence Breakdown -->
                @if(isset($result['scores']))
                <div class="mt-8 space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800">Confidence Breakdown</h3>

                    @foreach($result['scores'] as $label => $score)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium text-gray-700 capitalize">{{ $label }}</span>
                                <span class="font-bold text-gray-800">{{ number_format($score * 100, 1) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="confidence-bar h-3 rounded-full
                                    {{ strtolower($label) === 'positive' ? 'bg-green-500' : 'bg-red-500' }}"
                                     style="width: {{ $score * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif

                <!-- Processing Info -->
                @if(isset($result['processing_time']))
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <p class="text-sm text-gray-500">
                        Processing time: {{ number_format($result['processing_time'] * 1000, 0) }}ms
                    </p>
                </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Try Again Button -->
    <div class="text-center">
        <a href="{{ route('classification.index') }}"
           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-600 to-gray-800 text-white rounded-lg font-medium hover:from-gray-700 hover:to-gray-900 transition-all duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Try Another
        </a>
    </div>
</div>
@endsection
