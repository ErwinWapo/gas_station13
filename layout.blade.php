<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RFV Gasoline Station - Fuel Management System</title>

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @endif
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            background: linear-dark(135deg, #0f3978ff 100%, #17397cff 100%);
            min-height: 100vh;
        }
        
        
    </style>
</head>
<body data-server-ts="{{ now()->timestamp }}" class="antialiased">

    <div class="min-h-screen flex">

        {{-- Sidebar for authenticated users --}}
        @auth
            {{-- Desktop Sidebar --}}
            <div class="flex flex-shrink-0">
                <div class="flex flex-col w-64 bg-gradient-to-b from-blue-600 to-blue-700 text-white shadow-xl">
                    @include('components.sidebar')
                </div>
            </div>
        @endauth

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Header --}}
            <header class="bg-white/95 backdrop-blur-sm border-b border-gray-200/50 shadow-sm">
                <div class="flex items-center justify-between px-8 py-4">
                    {{-- Left Section --}}
                    <div class="flex items-center space-x-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">RFV Gasoline</h1>
                            <div class="flex items-center space-x-3 mt-1">
                                <span id="rfv-clock" class="font-mono bg-blue-50 text-blue-900 px-3 py-1 rounded-lg text-sm font-medium border border-blue-100"></span>
                                <span class="flex items-center space-x-1 text-sm text-emerald-600 font-medium bg-emerald-50 px-2 py-1 rounded-md">
                                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                                    <span>Live</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Right Section --}}
                    <div class="flex items-center space-x-4">
                        {{-- User Profile --}}
                        @auth
                        <div class="flex items-center space-x-4 pl-4 border-l border-gray-300">
                            <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-full flex items-center justify-center text-white font-semibold shadow-md">
                                {{-- Display user initials --}}
                                @php
                                    $name = Auth::user()->name;
                                    $initials = '';
                                    $names = explode(' ', $name);
                                    foreach ($names as $n) {
                                        $initials .= strtoupper(substr($n, 0, 1));
                                        if (strlen($initials) >= 2) break;
                                    }
                                @endphp
                                {{ $initials }}
                            </div>
                            <div class="flex flex-col">
                                <span class="font-medium text-gray-900">{{ Auth::user()->name }}</span>
                                <span class="text-sm text-gray-500">{{ Auth::user()->email }}</span>
                            </div>
                        </div>
                        @endauth
                    </div>
                </div>
            </header>

            {{-- Main Content --}}
            <main class="flex-1 p-8 overflow-auto">
                <div class="max-w-9xl mx-auto">
                    {{-- Page Header --}}
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-3">@yield('page-title', '')</h2>
                        <p class="text-lg text-dark-600 max-w-3xl">@yield('page-description', 'Welcome to RFV Gasoline Station Management System. Monitor fuel levels, track sales, and manage operations efficiently.')</p>
                    </div>

                    {{-- Content --}}
                    <div class="space-y-8">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    {{-- Enhanced Clock Script --}}
    <script>
        (function(){
            const body = document.body;
            const tsAttr = body.getAttribute('data-server-ts');
            const ts = tsAttr ? parseInt(tsAttr,10) * 1000 : null;
            const el = document.getElementById('rfv-clock');
            if(!ts || !el) return;
            
            let now = ts;
            
            function pad(n){ return n.toString().padStart(2,'0') }
            
            function update(){
                const d = new Date(now);
                const timeString = `${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
                
                el.textContent = timeString;
                el.title = `Server Time: ${d.toLocaleString()}`;
                
                // Add visual feedback for seconds change
                el.style.opacity = '0.9';
                setTimeout(() => {
                    el.style.opacity = '1';
                }, 100);
                
                now += 1000;
            }
            
            // Initial update
            update();
            
            // Smooth interval
            setInterval(update, 1000);
            
        })();
    </script>
</body>
</html>