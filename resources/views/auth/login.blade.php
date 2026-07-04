<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - GoTIC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { navy: '#0e1f4b', skyblue: '#2f7bd6' } } } }</script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-navy via-[#1a2f6b] to-[#3a1f7a] font-sans">
    <div class="bg-white rounded-2xl shadow-2xl p-10 w-full max-w-md">
        <h1 class="text-2xl font-extrabold text-navy mb-1 text-center">Go<span class="text-skyblue">TIC</span></h1>
        <p class="text-center text-slate-500 mb-8">Espace administration</p>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 rounded-xl p-3 mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-navy mb-2">Email</label>
                <input type="email" name="email" required class="w-full rounded-xl border-slate-200 px-4 py-3">
            </div>
            <div>
                <label class="block text-sm font-semibold text-navy mb-2">Mot de passe</label>
                <input type="password" name="password" required class="w-full rounded-xl border-slate-200 px-4 py-3">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember"> Se souvenir de moi
            </label>
            <button type="submit" class="w-full py-3 rounded-xl bg-skyblue text-white font-bold hover:bg-navy transition">Se connecter</button>
        </form>
    </div>
</body>
</html>