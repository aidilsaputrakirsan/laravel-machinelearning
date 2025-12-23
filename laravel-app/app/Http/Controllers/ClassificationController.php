<?php

namespace App\Http\Controllers;

use App\Services\MLService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClassificationController extends Controller
{
    protected MLService $mlService;

    public function __construct(MLService $mlService)
    {
        $this->mlService = $mlService;
    }

    /**
     * Show the main classification page
     */
    public function index()
    {
        $healthCheck = $this->mlService->healthCheck();
        $modelsInfo = $this->mlService->getModelsInfo();

        return view('classification.index', [
            'serviceStatus' => $healthCheck,
            'modelsInfo' => $modelsInfo['data'] ?? null,
        ]);
    }

    /**
     * Handle image classification request
     */
    public function classifyImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $image = $request->file('image');

        // Store the image temporarily for display
        $path = $image->store('classifications', 'public');
        $imageUrl = Storage::url($path);

        // Call ML service
        $result = $this->mlService->classifyImage($image);

        if (!$result['success']) {
            return back()->withErrors(['ml_error' => $result['error']])
                ->withInput();
        }

        return view('classification.result', [
            'result' => $result['data'],
            'imageUrl' => $imageUrl,
            'type' => 'image',
        ]);
    }

    /**
     * Handle sentiment analysis request
     */
    public function analyzeSentiment(Request $request)
    {
        $request->validate([
            'text' => 'required|string|min:3|max:5000',
        ]);

        $text = $request->input('text');

        // Call ML service
        $result = $this->mlService->analyzeSentiment($text);

        if (!$result['success']) {
            return back()->withErrors(['ml_error' => $result['error']])
                ->withInput();
        }

        return view('classification.result', [
            'result' => $result['data'],
            'inputText' => $text,
            'type' => 'sentiment',
        ]);
    }

    /**
     * API endpoint for health check
     */
    public function healthCheck()
    {
        return response()->json($this->mlService->healthCheck());
    }
}
