@extends('layouts.app')

@section('content')

{{-- HERO --}}
<section id="accueil" class="gradient-hero relative overflow-hidden pt-32 pb-24 md:pt-44 md:pb-32">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_20%_20%,white,transparent_35%)]"></div>
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center relative z-10">
        <div data-aos="fade-right">
            <p class="text-skyblue font-semibold tracking-wide mb-3">Optez pour un</p>
            <h1 class="text-4xl md:text-6xl font-extrabold text-white leading-tight mb-6">
                {{ $settings['hero_title'] ?? 'Partenaire de Confiance' }}
            </h1>
            <p class="text-white/80 text-lg mb-8 max-w-xl">
                {{ $settings['hero_subtitle'] ?? "GoTIC propose des solutions sur mesure, performantes et adaptées à tous les secteurs d'activité." }}
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#devis" class="px-7 py-3.5 rounded-full bg-skyblue text-white font-semibold glow-btn hover:bg-white hover:text-navy transition">Demander un devis gratuit</a>
                <a href="#services" class="px-7 py-3.5 rounded-full border border-white/40 text-white font-semibold hover:bg-white/10 transition">Nos services</a>
            </div>
        </div>

        <div class="relative flex justify-center" data-aos="fade-left">
            <div class="w-72 h-72 md:w-96 md:h-96 rounded-full bg-white/10 border-4 border-white/30 float overflow-hidden flex items-center justify-center">
                <i class="bi bi-laptop text-white text-8xl"></i>
            </div>
            <div class="absolute -bottom-4 -right-2 md:right-4 bg-white rounded-full w-32 h-32 md:w-40 md:h-40 flex flex-col items-center justify-center shadow-2xl badge-pulse">
                <span class="text-navy text-3xl md:text-4xl font-extrabold">{{ $settings['discount_percent'] ?? 30 }}%</span>
                <span class="text-navy/70 text-xs text-center px-2">Offert sur tous nos services</span>
            </div>
        </div>
    </div>
</section>

{{-- POURQUOI NOUS --}}
<section id="pourquoi" class="max-w-7xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-12 items-center">
    <div data-aos="fade-up">
        <p class="text-skyblue font-semibold mb-2">Pourquoi <span class="text-navy font-bold">nous choisir ?</span></p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-navy mb-6">Une expertise digitale à votre service</h2>
        <p class="text-slate-600 text-lg mb-6">GoTIC propose des solutions sur mesure, performantes et adaptées à tous les secteurs d'activité.</p>
        <ul class="space-y-4">
            @foreach ([
                'Equipe experte et réactive',
                'Solutions sur mesure adaptées à votre secteur',
                'Accompagnement de A à Z',
                'Support et maintenance continue',
            ] as $point)
            <li class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-skyblue/10 text-skyblue flex items-center justify-center"><i class="bi bi-check-lg"></i></span>
                <span class="text-slate-700">{{ $point }}</span>
            </li>
            @endforeach
        </ul>
    </div>
    <div class="grid grid-cols-2 gap-4" data-aos="zoom-in">
        @foreach ([['bi-people-fill','Clients satisfaits'],['bi-award-fill','Projets livrés'],['bi-clock-fill','Support réactif'],['bi-shield-check','Solutions fiables']] as [$icon, $label])
        <div class="bg-slate-50 rounded-2xl p-6 text-center border border-slate-100 hover:border-skyblue transition">
            <i class="bi {{ $icon }} text-skyblue text-3xl mb-2"></i>
            <p class="text-navy font-semibold text-sm">{{ $label }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- SERVICES --}}
<section id="services" class="bg-slate-50 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-14" data-aos="fade-up">
            <p class="text-skyblue font-semibold mb-2">Nos Services</p>
            <h2 class="text-3xl md:text-4xl font-extrabold text-navy">Des solutions digitales complètes</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($services as $service)
            <div class="service-card bg-white rounded-2xl p-8 shadow-sm border border-slate-100" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                <div class="w-14 h-14 rounded-xl bg-skyblue/10 text-skyblue flex items-center justify-center text-2xl mb-5">
                    <i class="bi {{ $service->icon }}"></i>
                </div>
                <h3 class="text-xl font-bold text-navy mb-2">{{ $service->title }}</h3>
                <p class="text-slate-600 text-sm">{{ $service->description }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- NOS REALISATIONS --}}
<section id="realisations" class="max-w-7xl mx-auto px-6 py-20">
    <div class="text-center max-w-2xl mx-auto mb-14" data-aos="fade-up">
        <p class="text-skyblue font-semibold mb-2">Nos Réalisations</p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-navy">Quelques projets dont nous sommes fiers</h2>
    </div>

    @if ($realisations->isEmpty())
        <p class="text-slate-500 text-center">Aucune réalisation publiée pour le moment.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($realisations as $r)
            <div class="group relative rounded-2xl overflow-hidden shadow-sm border border-slate-100 bg-white"
                 data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                <div class="h-52 bg-slate-100 overflow-hidden">
                    @if ($r->cover_image)
                        <img src="{{ asset('storage/' . $r->cover_image) }}" alt="{{ $r->title }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300 text-4xl"><i class="bi bi-image"></i></div>
                    @endif

                    @if ($r->is_featured)
                        <span class="absolute top-3 left-3 bg-skyblue text-white text-xs font-semibold px-3 py-1 rounded-full">Coup de cœur</span>
                    @endif
                </div>
                <div class="p-6">
                    @if ($r->category)
                        <span class="text-xs font-semibold text-skyblue uppercase tracking-wide">{{ $r->category }}</span>
                    @endif
                    <h3 class="text-lg font-bold text-navy mt-1 mb-2">{{ $r->title }}</h3>
                    @if ($r->description)
                        <p class="text-slate-600 text-sm mb-4">{{ Str::limit($r->description, 100) }}</p>
                    @endif
                    <div class="flex items-center justify-between text-xs text-slate-400">
                        <span>{{ $r->client_name }}</span>
                        @if ($r->project_url)
                            <a href="{{ $r->project_url }}" target="_blank" class="text-skyblue font-semibold flex items-center gap-1 hover:underline">
                                Voir le projet <i class="bi bi-arrow-up-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</section>

{{-- TEMOIGNAGES --}}
<section id="temoignages" class="max-w-7xl mx-auto px-6 py-20">
    <div class="text-center max-w-2xl mx-auto mb-14" data-aos="fade-up">
        <p class="text-skyblue font-semibold mb-2">Témoignages</p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-navy">Ce que disent nos clients</h2>
    </div>
    <div class="grid md:grid-cols-3 gap-8">
        @forelse ($testimonials as $t)
        <div class="bg-white rounded-2xl p-8 shadow-md border border-slate-100" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <div class="flex gap-1 text-amber-400 mb-4">
                @for ($i = 0; $i < 5; $i++)
                    <i class="bi {{ $i < $t->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                @endfor
            </div>
            <p class="text-slate-600 italic mb-6">"{{ $t->message }}"</p>
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-navy text-white flex items-center justify-center font-bold overflow-hidden">
                    @if ($t->photo)
                        <img src="{{ asset('storage/' . $t->photo) }}" class="w-full h-full object-cover" alt="{{ $t->client_name }}">
                    @else
                        {{ strtoupper(substr($t->client_name, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <p class="font-semibold text-navy text-sm">{{ $t->client_name }}</p>
                    <p class="text-slate-500 text-xs">{{ $t->company }}</p>
                </div>
            </div>
        </div>
        @empty
        <p class="text-slate-500 col-span-3 text-center">Aucun témoignage pour le moment.</p>
        @endforelse
    </div>
</section>

{{-- FORMULAIRE DEVIS --}}
<section id="devis" class="gradient-hero py-20">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-12" data-aos="fade-up">
            <p class="text-skyblue font-semibold mb-2">Devis gratuit</p>
            <h2 class="text-3xl md:text-4xl font-extrabold text-white">Parlez-nous de votre projet</h2>
            <p class="text-white/70 mt-3">Remplissez le formulaire, notre équipe vous répond directement sur WhatsApp.</p>
        </div>

        @if (session('success'))
            <div class="bg-green-500/20 border border-green-400 text-white rounded-xl p-4 mb-6" data-aos="fade-up">
                <i class="bi bi-check-circle-fill mr-2"></i>{{ session('success') }}
                @if (session('wa_link'))
                    <a href="{{ session('wa_link') }}" target="_blank" class="underline font-semibold ml-2">Ouvrir WhatsApp</a>
                @endif
            </div>
        @endif

        <form action="{{ route('quote.store') }}" method="POST" class="bg-white rounded-2xl p-8 md:p-10 shadow-2xl grid md:grid-cols-2 gap-6" data-aos="zoom-in">
            @csrf
            <div class="md:col-span-1">
                <label class="block text-sm font-semibold text-navy mb-2">Nom complet *</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required
                       class="w-full rounded-xl border-slate-200 focus:border-skyblue focus:ring-skyblue px-4 py-3">
                @error('full_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-1">
                <label class="block text-sm font-semibold text-navy mb-2">Téléphone *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                       class="w-full rounded-xl border-slate-200 focus:border-skyblue focus:ring-skyblue px-4 py-3">
                @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-1">
                <label class="block text-sm font-semibold text-navy mb-2">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-xl border-slate-200 focus:border-skyblue focus:ring-skyblue px-4 py-3">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-1">
                <label class="block text-sm font-semibold text-navy mb-2">Société</label>
                <input type="text" name="company" value="{{ old('company') }}"
                       class="w-full rounded-xl border-slate-200 focus:border-skyblue focus:ring-skyblue px-4 py-3">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-navy mb-2">Service concerné</label>
                <select name="service_id" class="w-full rounded-xl border-slate-200 focus:border-skyblue focus:ring-skyblue px-4 py-3">
                    <option value="">-- Choisir un service --</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-navy mb-2">Décrivez votre besoin *</label>
                <textarea name="message" rows="4" required
                          class="w-full rounded-xl border-slate-200 focus:border-skyblue focus:ring-skyblue px-4 py-3">{{ old('message') }}</textarea>
                @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="w-full py-4 rounded-xl bg-skyblue text-white font-bold text-lg glow-btn hover:bg-navy transition">
                    <i class="bi bi-send-fill mr-2"></i>Envoyer ma demande
                </button>
            </div>
        </form>
    </div>
</section>

@endsection