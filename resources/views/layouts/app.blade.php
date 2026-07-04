<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['site_name'] ?? 'GoTIC - Conception Digitale' }}</title>
    <meta name="description" content="GoTIC propose des solutions digitales sur mesure : création de site web, applications mobiles, SEO, marketing digital, graphic design et maintenance informatique.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        navy: '#0e1f4b',
                        skyblue: '#2f7bd6',
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .gradient-hero {
            background: linear-gradient(135deg, #0e1f4b 0%, #1a2f6b 45%, #3a1f7a 100%);
        }
        .glow-btn {
            position: relative;
            overflow: hidden;
        }
        .glow-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,.35), transparent);
            transform: translateX(-100%);
        }
        .glow-btn:hover::after { animation: shine 1s forwards; }
        @keyframes shine { to { transform: translateX(100%); } }

        .float { animation: floaty 5s ease-in-out infinite; }
        @keyframes floaty { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-14px)} }

        .badge-pulse { animation: pulseRing 2.2s infinite; }
        @keyframes pulseRing {
            0% { box-shadow: 0 0 0 0 rgba(47,123,214,.55); }
            70% { box-shadow: 0 0 0 18px rgba(47,123,214,0); }
            100% { box-shadow: 0 0 0 0 rgba(47,123,214,0); }
        }

        .service-card { transition: transform .35s ease, box-shadow .35s ease; }
        .service-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px -12px rgba(14,31,75,.25); }

        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-thumb { background: #2f7bd6; border-radius: 10px; }
    </style>
</head>
<body class="text-slate-800 bg-white">

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.whatsapp-float')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true, easing: 'ease-out-cubic' });
    </script>
    @stack('scripts')
</body>
</html>