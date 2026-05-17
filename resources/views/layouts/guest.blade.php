<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Clovy</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%234d8a6c'/><text x='50' y='72' font-family='Arial' font-size='65' font-weight='bold' fill='white' text-anchor='middle'>C</text></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-[#f5f7f9]">

    <div class="min-h-screen grid lg:grid-cols-2">

        <!-- Left Side -->
        <div class="hidden lg:flex relative overflow-hidden bg-[#6FAF90] p-16">

            <div class="absolute inset-0">

                <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>

                <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-white/10 rounded-full blur-3xl"></div>

            </div>

            <div class="relative z-10 flex flex-col justify-between text-white">

                <div>

                    <div class="flex items-center gap-4">

                        <div class="w-14 h-14 rounded-3xl bg-white/20 backdrop-blur flex items-center justify-center text-white font-extrabold text-3xl">C</div>

                        <div>
                            <h1 class="text-3xl font-bold">
                                Clovy
                            </h1>

                            <p class="text-white/80 text-sm">
                                Monitoring Balita
                            </p>
                        </div>

                    </div>

                </div>

                <div>

                    <h2 class="text-5xl font-bold leading-tight max-w-xl">
                        Pantau Pertumbuhan Balita
                        Dengan Sistem Modern Berbasis WHO
                    </h2>

                    <p class="mt-8 text-lg text-white/80 leading-relaxed max-w-lg">
                        Clovy membantu orang tua memonitor pertumbuhan anak usia 0–5 tahun secara mudah, modern, dan terstruktur.
                    </p>

                </div>

                <div class="flex items-center gap-10 text-sm text-white/80">

                    <span>Monitoring</span>
                    <span>WHO Standard</span>
                    <span>Healthcare System</span>

                </div>

            </div>

        </div>

        <!-- Right Side -->
        <div class="flex items-center justify-center p-6 lg:p-16">

            <div class="w-full max-w-md">

                <div class="mb-4 lg:hidden text-center">
                    <h2 class="text-3xl font-extrabold text-[#4d8a6c]">Clovy</h2>
                </div>

                <div class="bg-white border border-gray-100 shadow-xl rounded-[32px] p-8">

                    {{ $slot }}

                </div>

            </div>

        </div>

    </div>

</body>
</html>