@extends('layouts.admin')
@section('title', 'Paramètres du site')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100 max-w-3xl space-y-6">
    @csrf @method('PUT')

    <div class="grid md:grid-cols-2 gap-5">
        @php
            $fields = [
                'site_name' => 'Nom du site',
                'hero_title' => 'Titre principal (Hero)',
                'discount_percent' => 'Pourcentage de réduction',
                'phone' => 'Téléphone',
                'whatsapp_number' => 'Numéro WhatsApp (format 2250747637563)',
                'email' => 'Email de contact',
                'address' => 'Adresse',
                'website' => 'Site web',
                'facebook_url' => 'Lien Facebook',
                'linkedin_url' => 'Lien LinkedIn',
                'instagram_url' => 'Lien Instagram',
            ];
        @endphp
        @foreach ($fields as $key => $label)
        <div class="{{ in_array($key, ['hero_title']) ? 'md:col-span-2' : '' }}">
            <label class="block text-sm font-semibold text-navy mb-2">{{ $label }}</label>
            <input type="text" name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}" class="w-full rounded-xl border-slate-200 px-4 py-3">
        </div>
        @endforeach
    </div>

    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Sous-titre (Hero)</label>
        <textarea name="hero_subtitle" rows="3" class="w-full rounded-xl border-slate-200 px-4 py-3">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
    </div>

    <button class="px-6 py-3 rounded-xl bg-skyblue text-white font-semibold hover:bg-navy transition">Enregistrer les modifications</button>
</form>
@endsection