<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error | LaraCopilot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-red-50 via-orange-50 to-pink-50 font-sans">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="text-center max-w-2xl mx-auto">
            <!-- AI Error Icon -->
            <div class="mb-8">
                <div class="w-32 h-32 bg-gradient-to-r from-red-500 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl">
                    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex justify-center space-x-2 mb-4">
                    <div class="w-2 h-2 bg-red-400 rounded-full animate-pulse"></div>
                    <div class="w-2 h-2 bg-orange-400 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                    <div class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                </div>
            </div>

            <!-- Error Content -->
            <h1 class="text-4xl md:text-6xl font-bold bg-gradient-to-r from-red-600 to-orange-700 bg-clip-text text-transparent mb-4">500</h1>
            <h2 class="text-2xl md:text-3xl font-semibold text-slate-800 mb-6">AI Development Team Error</h2>
            <p class="text-lg text-slate-600 mb-8 leading-relaxed">
                Our AI development team encountered an unexpected issue while processing your MVP. 
                We're automatically debugging and will have this resolved shortly.
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
                <button onclick="location.reload()" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-red-500 to-orange-600 hover:from-red-600 hover:to-orange-700 text-white rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Retry AI Process
                </button>
                <a href="/" class="inline-flex items-center px-8 py-4 bg-white/80 backdrop-blur-md border border-red-200 hover:bg-white text-slate-700 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Back to Platform
                </a>
            </div>

            <!-- AI Status Dashboard -->
            <div class="bg-white/90 backdrop-blur-md rounded-2xl p-6 border border-red-100 shadow-xl">
                <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    AI System Status
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                        <span class="text-slate-600">Code Generation: Online</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></div>
                        <span class="text-slate-600">MVP Builder: Recovering</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                        <span class="text-slate-600">Support Team: Available</span>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-200">
                    <p class="text-slate-600 text-sm mb-2">Need immediate assistance?</p>
                    <a href="mailto:support@laracopilot.com" class="text-red-600 hover:text-red-700 font-medium">support@laracopilot.com</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>