<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TuakanGaji | Maintenance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes progress {
            from { width: 0%; }
            to { width: 75%; }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .animate-progress {
            animation: progress 2s ease-in-out infinite alternate;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-[#080808] text-white flex items-center justify-center px-6 py-12">

    <x-maintenance></x-maintenance>

</body>
</html>
