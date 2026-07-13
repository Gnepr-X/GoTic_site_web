<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin GoTIC - @yield('title', 'Tableau de bord')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { navy: '#0e1f4b', skyblue: '#2f7bd6' } } } }</script>
</head>
<body class="bg-slate-100 font-sans text-slate-800">
<div class="flex min-h-screen">
    <aside class="w-64 bg-navy text-white flex-shrink-0 hidden md:flex flex-col">
        <div class="h-20 flex items-center px-6 text-xl font-extrabold border-b border-white/10">Go<span class="text-skyblue">TIC</span> Admin</div>
        <nav class="flex-1 px-4 py-6 space-y-1">
            @php $link = 'flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/10 transition'; @endphp
            <a href="{{ route('admin.dashboard') }}" class="{{ $link }} {{ request()->routeIs('admin.dashboard') ? 'bg-skyblue' : '' }}"><i class="bi bi-speedometer2"></i> Tableau de bord</a>
            <a href="{{ route('admin.quotes.index') }}" class="{{ $link }} {{ request()->routeIs('admin.quotes.*') ? 'bg-skyblue' : '' }}"><i class="bi bi-envelope-paper"></i> Demandes de devis</a>
            <a href="{{ route('admin.services.index') }}" class="{{ $link }} {{ request()->routeIs('admin.services.*') ? 'bg-skyblue' : '' }}"><i class="bi bi-grid-3x3-gap"></i> Services</a>
            <a href="{{ route('admin.testimonials.index') }}" class="{{ $link }} {{ request()->routeIs('admin.testimonials.*') ? 'bg-skyblue' : '' }}"><i class="bi bi-chat-quote"></i> Témoignages</a>
            <a href="{{ route('admin.realisations.index') }}" class="{{ $link }} {{ request()->routeIs('admin.realisations.*') ? 'bg-skyblue' : '' }}"><i class="bi bi-kanban"></i> Nos Réalisations</a>
            <a href="{{ route('admin.settings.edit') }}" class="{{ $link }} {{ request()->routeIs('admin.settings.*') ? 'bg-skyblue' : '' }}"><i class="bi bi-gear"></i> Paramètres du site</a>
            <a href="{{ route('home') }}" target="_blank" class="{{ $link }}"><i class="bi bi-box-arrow-up-right"></i> Voir le site</a>
        </nav>
        <form action="{{ route('admin.logout') }}" method="POST" class="p-4 border-t border-white/10">
            @csrf
            <button class="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-500/20 text-red-300"><i class="bi bi-box-arrow-right"></i> Déconnexion</button>
        </form>
    </aside>

    <main class="flex-1 p-6 md:p-10">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-extrabold text-navy">@yield('title', 'Tableau de bord')</h1>
            <span class="text-sm text-slate-500">{{ auth()->user()->name ?? '' }}</span>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 rounded-xl p-4 mb-6">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 rounded-xl p-4 mb-6">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>