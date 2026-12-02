<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Wargalab SI - Universitas Trunojoyo Madura</title>
    <!-- Tailwind CSS: CDN Play (aktifkan custom colors) + compiled output -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#172B4D',        // Dark Navy (60% Dominan)
                        primaryDark: '#0F1E38',    // Deep Navy
                        cream: '#F4E6C1',          // Krem / Champagne (30% Sekunder)
                        creamLight: '#FAF6EB',     // Soft Cream Canvas
                        accent: '#F28C28',         // Oranye Cerah (10% Aksen)
                        accentHover: '#dc7a19',    // Deep Orange
                        sage: '#7BA68D',           // Hijau Sage
                        olive: '#2E3D1F',          // Hijau Zaitun Gelap
                        dark: '#172B4D',
                        lightbg: '#FAF6EB',
                    },
                    fontFamily: {
                        sans: ['Segoe UI', 'Tahoma', 'Geneva', 'Verdana', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        /* Custom scrollbar & badge animations */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #FAF6EB;
        }
        ::-webkit-scrollbar-thumb {
            background: #7BA68D;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #172B4D;
        }
    </style>
    @stack('styles')
</head>
<body class="font-sans text-[#2E3D1F] leading-[1.6] bg-[#FAF6EB] antialiased selection:bg-[#F4E6C1] selection:text-[#172B4D]">
    @unless(request()->routeIs('login', 'register'))
        @include('components.navbar')
    @endunless

    @yield('content')

    @unless(request()->routeIs('login', 'register'))
        @include('components.footer')

        @include('components.modals-scripts')
    @endunless
    @stack('scripts')
</body>
</html>
