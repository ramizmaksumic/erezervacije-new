<!DOCTYPE html>
<html lang="bs">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <title>Erezervacije - Sistem online rezervacija za restorane</title>
    <meta name="description" content="Profesionalni digitalni sistem rezervacija za restorane i hotele. Automatizujte rezervacije, smanjite greške i imajte potpunu kontrolu. ">

    <meta name="robots" content="@yield('meta_robots', 'index, follow')">



    <meta name="keywords" content="@yield('meta_keywords', 'online rezervacije')">
    <meta name="author" content="@yield('meta_author', 'Ramiz Maksumić')">
    <meta name="publisher" content="@yield('meta_publisher', 'Reunion web & marketing agencija')">

    <!-- OpenGraph -->
    <meta property="og:title" content="@yield('og_title', 'Erezervacije - Sistem online rezervacija za restorane')">
    <meta property="og:description" content="@yield('og_description', 'Rezervacije bez telefonskog haosa.')">
    <meta property="og:image" content="@yield('og_image', asset('images/erezervacije.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!-- canonical -->
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-white text-slate-800 font-sans">
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="container mx-auto px-6">
            <div class="flex items-center justify-between h-16">

                <!-- LOGO -->
                <a href="/" class="font-heading text-xl font-bold text-slate-900">
                    <span class="font-heading text-xl font-bold">
                        <img src="{{ asset('images/erezervacije-logo.png') }}" alt="erezervacije logo" class="w-48">
                    </span>
                </a>

                <!-- DESNI DIO -->
                <div class="hidden md:flex items-center gap-8">

                    <a href="#kako-radi" class="text-slate-600 hover:text-slate-900 font-medium">
                        Kako radi
                    </a>

                    <a href="#funkcije" class="text-slate-600 hover:text-slate-900 font-medium">
                        Funkcije
                    </a>

                    <a href="#cijena" class="text-slate-600 hover:text-slate-900 font-medium">
                        Cijena
                    </a>

                    <!-- CTA -->
                    <a href="#demo" class="bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-semibold shadow-md shadow-emerald-200">
                        Zatraži demo
                    </a>

                </div>

                <!-- mobile menu icon -->
                <button class="md:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

            </div>
        </div>
    </nav>

    @yield('content')

</body>

</html>