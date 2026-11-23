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
                        primary: '#0065FF',        // Royal Blue (#0065FF) - Trello/Atlassian style
                        primaryLight: '#DEEBFF',   // Biru muda lembut
                        accent: '#F59E0B',         // Golden Amber (#F59E0B) - Selaras Logo SI UTM
                        accentHover: '#D97706',    // Deep Amber (#D97706)
                        dark: '#172B4D',           // Dark Navy (#172B4D)
                        lightbg: '#F4F5F7',        // Soft Gray / Light Neutral (#F4F5F7)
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
            background: #F4F5F7;
        }
        ::-webkit-scrollbar-thumb {
            background: #DFE1E6;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #0065FF;
        }
    </style>
    @stack('styles')
</head>
<body class="font-sans text-[#172B4D] leading-[1.6] bg-white antialiased selection:bg-[#DEEBFF] selection:text-[#0052CC]">
    @include('components.navbar')

    @yield('content')

    @include('components.footer')

    @include('components.modals-scripts')
    @stack('scripts')
</body>
</html>
