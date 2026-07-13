<header x-data="{ open: false, scrolled: false }"
        x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 20)"
        :class="scrolled ? 'bg-white/95 shadow-md backdrop-blur' : 'bg-transparent'"
        class="fixed w-full z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-6 flex items-center justify-between h-20">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <span class="text-2xl font-extrabold" :class="scrolled ? 'text-navy' : 'text-white'">Go<span class="text-skyblue">TIC</span></span>
        </a>

        <nav class="hidden md:flex items-center gap-8 font-medium" :class="scrolled ? 'text-navy' : 'text-white'">
            <a href="#accueil" class="hover:text-skyblue transition">Accueil</a>
            <a href="#services" class="hover:text-skyblue transition">Services</a>
            <a href="#pourquoi" class="hover:text-skyblue transition">Pourquoi nous</a>
            <a href="#temoignages" class="hover:text-skyblue transition">Témoignages</a>
            <a href="#devis" class="ml-2 px-5 py-2.5 rounded-full bg-skyblue text-white font-semibold glow-btn hover:bg-navy transition">Demander un devis</a>
        </nav>

        <button @click="open = !open" class="md:hidden text-2xl" :class="scrolled ? 'text-navy' : 'text-white'">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <div x-show="open" x-transition class="md:hidden bg-white shadow-lg px-6 py-4 flex flex-col gap-4 text-navy font-medium">
        <a href="#accueil" @click="open=false">Accueil</a>
        <a href="#services" @click="open=false">Services</a>
        <a href="#realisations" class="hover:text-skyblue transition">Réalisations</a>
        <a href="#pourquoi" @click="open=false">Pourquoi nous</a>
        <a href="#temoignages" @click="open=false">Témoignages</a>
        <a href="#devis" @click="open=false" class="px-4 py-2 rounded-full bg-skyblue text-white text-center">Demander un devis</a>
    </div>
</header>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>