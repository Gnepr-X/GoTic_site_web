@extends('layouts.admin')
@section('title', 'Témoignages')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.testimonials.create') }}" class="px-5 py-2.5 rounded-xl bg-skyblue text-white font-semibold hover:bg-navy transition">
        <i class="bi bi-plus-lg mr-1"></i> Ajouter un témoignage
    </a>
</div>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($testimonials as $t)
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-11 h-11 rounded-full bg-navy text-white flex items-center justify-center font-bold overflow-hidden">
                @if ($t->photo)
                    <img src="{{ asset('storage/' . $t->photo) }}" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($t->client_name, 0, 1)) }}
                @endif
            </div>
            <div>
                <p class="font-semibold text-navy text-sm">{{ $t->client_name }}</p>
                <p class="text-slate-500 text-xs">{{ $t->company }}</p>
            </div>
        </div>
        <p class="text-slate-600 text-sm italic mb-4">"{{ Str::limit($t->message, 100) }}"</p>
        <div class="flex items-center justify-between">
            <span class="px-2 py-1 rounded-full text-xs {{ $t->is_published ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                {{ $t->is_published ? 'Publié' : 'Masqué' }}
            </span>
            <div class="space-x-2">
                <a href="{{ route('admin.testimonials.edit', $t) }}" class="text-skyblue"><i class="bi bi-pencil-square"></i></a>
                <form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce témoignage ?')">
                    @csrf @method('DELETE')
                    <button class="text-red-500"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <p class="text-slate-400 col-span-3 text-center py-10">Aucun témoignage enregistré.</p>
    @endforelse
</div>
@endsection