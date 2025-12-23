<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ML Classification') - {{ config('app.name') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Styles -->
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-shadow {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }
        .upload-zone {
            border: 2px dashed #cbd5e0;
            transition: all 0.3s ease;
        }
        .upload-zone:hover,
        .upload-zone.dragover {
            border-color: #667eea;
            background-color: #f7fafc;
        }
        .confidence-bar {
            transition: width 0.5s ease-out;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="gradient-bg text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('classification.index') }}" class="flex items-center space-x-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="font-bold text-xl">ML Classifier</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <span id="service-status" class="flex items-center text-sm">
                        <span class="w-2 h-2 rounded-full mr-2 bg-yellow-400"></span>
                        Checking...
                    </span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($errors->any())
            <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded" role="alert">
                <p class="font-bold">Error</p>
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <p class="text-center text-gray-500 text-sm">
                Laravel + ML Microservice Demo | Built with Laravel & FastAPI
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Check ML service status
        async function checkServiceStatus() {
            const statusEl = document.getElementById('service-status');
            try {
                const response = await fetch('{{ route("api.health") }}');
                const data = await response.json();

                if (data.status === 'healthy') {
                    statusEl.innerHTML = '<span class="w-2 h-2 rounded-full mr-2 bg-green-400"></span>ML Service Online';
                } else {
                    statusEl.innerHTML = '<span class="w-2 h-2 rounded-full mr-2 bg-red-400"></span>ML Service Offline';
                }
            } catch (e) {
                statusEl.innerHTML = '<span class="w-2 h-2 rounded-full mr-2 bg-red-400"></span>ML Service Offline';
            }
        }

        // Check status on page load
        checkServiceStatus();

        // Check status every 30 seconds
        setInterval(checkServiceStatus, 30000);
    </script>

    @stack('scripts')
</body>
</html>
