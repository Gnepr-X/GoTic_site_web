@extends('layouts.admin')
@section('title', 'Services')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.services.create') }}" class="px-5 py-2.5 rounded-xl bg-skyblue text-white font-semibold hover:bg-navy transition">
        <i class="bi bi-plus-lg mr-1"></i> Ajouter un service
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-left">
            <tr>
                <th class="py-3 px-4">Icône</th>
                <th>Titre</th>
                <th>Ordre</th>
                <th>Statut</th>
                <th class="text-right px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($services as $service)
            <tr class="border-t">
                <td class="py-3 px-4"><i class="bi {{ $service->icon }} text-skyblue text-xl"></i></td>
                <td class="font-medium text-navy">{{ $service->title }}</td>
                <td>{{ $service->order }}</td>
                <td>
                    <span class="px-2 py-1 rounded-full text-xs {{ $service->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ $service->is_active ? 'Actif' : 'Inactif' }}
                    </span>
                </td>
                <td class="text-right px-4 space-x-2">
                    <a href="{{ route('admin.services.edit', $service) }}" class="text-skyblue"><i class="bi bi-pencil-square"></i></a>
                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce service ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="py-6 text-center text-slate-400">Aucun service enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection