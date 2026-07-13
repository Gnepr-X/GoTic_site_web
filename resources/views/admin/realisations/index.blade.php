@extends('layouts.admin')
@section('title', 'Nos Réalisations')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.realisations.create') }}" class="px-5 py-2.5 rounded-xl bg-skyblue text-white font-semibold hover:bg-navy transition">
        <i class="bi bi-plus-lg mr-1"></i> Ajouter une réalisation
    </a>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($realisations as $r)
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="h-40 bg-slate-100 flex items-center justify-center overflow-hidden">
            @if ($r->cover_image)
                <img src="{{ asset('storage/' . $r->cover_image) }}" class="w-full h-full object-cover">
            @else
                <i class="bi bi-image text-slate-300 text-4xl"></i>
            @endif
        </div>
        <div class="p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-skyblue">{{ $r->category ?? 'Non catégorisé' }}</span>
                @if ($r->is_featured)
                    <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Mise en avant</span>
                @endif
            </div>
            <h3 class="font-bold text-navy mb-1">{{ $r->title }}</h3>
            <p class="text-slate-500 text-xs mb-3">{{ $r->client_name }}</p>
            <div class="flex items-center justify-between">
                <span class="px-2 py-1 rounded-full text-xs {{ $r->is_published ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                    {{ $r->is_published ? 'Publié' : 'Masqué' }}
                </span>
                <div class="space-x-2">
                    <a href="{{ route('admin.realisations.edit', $r) }}" class="text-skyblue"><i class="bi bi-pencil-square"></i></a>
                    <form action="{{ route('admin.realisations.destroy', $r) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette réalisation ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <p class="text-slate-400 col-span-3 text-center py-10">Aucune réalisation enregistrée.</p>
    @endforelse
</div>
@endsection