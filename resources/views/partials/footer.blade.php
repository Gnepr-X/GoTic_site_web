<footer class="bg-navy text-white pt-16 pb-8 mt-10">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-10">
        <div>
            <a href="{{route('admin.login')}}">

                <h3 class="text-2xl font-extrabold mb-3">Go<span class="text-skyblue">TIC</span></h3>
            </a>
            <p class="text-white/70 text-sm">{{ $settings['site_name'] ?? 'GoTIC - Conception Digitale' }}. Votre partenaire digital de confiance en Côte d'Ivoire.</p>
        </div>
        <div>
            <h4 class="font-semibold mb-3">Nos services</h4>
            <ul class="space-y-2 text-white/70 text-sm">
                <li>Création Site web</li>
                <li>Applications web & mobile</li>
                <li>Référencement (SEO-SEM)</li>
                <li>Marketing digital</li>
                <li>Graphic Design</li>
                <li>Maintenance informatique</li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold mb-3">Contact</h4>
            <ul class="space-y-2 text-white/70 text-sm">
                <li><i class="bi bi-telephone mr-2"></i>{{ $settings['phone'] ?? '+225 07 47 63 75 63' }}</li>
                <li><i class="bi bi-envelope mr-2"></i>{{ $settings['email'] ?? 'contact@gotic-ci.com' }}</li>
                <li><i class="bi bi-geo-alt mr-2"></i>{{ $settings['address'] ?? "Côte d'Ivoire" }}</li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold mb-3">Suivez-nous</h4>
            <div class="flex gap-3">
                <a href="#" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-skyblue transition"><i class="bi bi-facebook"></i></a>
                <a href="#" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-skyblue transition"><i class="bi bi-linkedin"></i></a>
                <a href="#" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-skyblue transition"><i class="bi bi-instagram"></i></a>
            </div>
        </div>
    </div>
    <div class="text-center text-white/50 text-sm mt-10 border-t border-white/10 pt-6">
        &copy; 2026 GoTIC - Conception Digitale. Tous droits réservés.
    </div>
</footer>