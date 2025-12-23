<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class MLService
{
    protected string $baseUrl;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('services.ml.url');
        $this->timeout = config('services.ml.timeout', 30);
    }

    /**
     * Check if ML service is healthy
     */
    public function healthCheck(): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get("{$this->baseUrl}/health");

            if ($response->successful()) {
                return [
                    'status' => 'healthy',
                    'data' => $response->json(),
                ];
            }

            return [
                'status' => 'unhealthy',
                'error' => 'Service returned non-200 status',
            ];
        } catch (Exception $e) {
            Log::error('ML Service health check failed', [
                'error' => $e->getMessage(),
            ]);

            return [
                'status' => 'unavailable',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Classify an uploaded image
     */
    public function classifyImage(UploadedFile $image): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->attach(
                    'file',
                    file_get_contents($image->getRealPath()),
                    $image->getClientOriginalName()
                )
                ->post("{$this->baseUrl}/predict/image");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            $errorData = $response->json();

            return [
                'success' => false,
                'error' => $errorData['detail'] ?? 'Classification failed',
            ];
        } catch (Exception $e) {
            Log::error('Image classification failed', [
                'error' => $e->getMessage(),
                'file' => $image->getClientOriginalName(),
            ]);

            return [
                'success' => false,
                'error' => 'Failed to connect to ML service: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Analyze sentiment of text
     */
    public function analyzeSentiment(string $text): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/predict/sentiment", [
                    'text' => $text,
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            $errorData = $response->json();

            return [
                'success' => false,
                'error' => $errorData['detail'] ?? 'Sentiment analysis failed',
            ];
        } catch (Exception $e) {
            Log::error('Sentiment analysis failed', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => 'Failed to connect to ML service: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get available models info
     */
    public function getModelsInfo(): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get("{$this->baseUrl}/models");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            return [
                'success' => false,
                'error' => 'Failed to get models info',
            ];
        } catch (Exception $e) {
            Log::error('Failed to get models info', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
