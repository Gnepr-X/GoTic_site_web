@extends('layouts.admin')
@section('title', 'Tableau de bord')

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    @foreach ([
        ['Demandes totales', $stats['total_quotes'], 'bi-envelope-paper', 'bg-blue-500'],
        ['Nouvelles demandes', $stats['new_quotes'], 'bi-bell', 'bg-amber-500'],
        ['Services actifs', $stats['services'], 'bi-grid-3x3-gap', 'bg-emerald-500'],
        ['Témoignages', $stats['testimonials'], 'bi-chat-quote', 'bg-purple-500'],
    ] as [$label, $value, $icon, $color])
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
        <div class="w-12 h-12 rounded-xl {{ $color }} text-white flex items-center justify-center text-xl mb-4"><i class="bi {{ $icon }}"></i></div>
        <p class="text-3xl font-extrabold text-navy">{{ $value }}</p>
        <p class="text-slate-500 text-sm">{{ $label }}</p>
    </div>
    @endforeach
</div>

<div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
    <h2 class="text-lg font-bold text-navy mb-4">Dernières demandes de devis</h2>
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-slate-500 border-b">
                <th class="py-2">Nom</th><th>Téléphone</th><th>Service</th><th>Statut</th><th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($latestQuotes as $q)
            <tr class="border-b last:border-0">
                <td class="py-3"><a href="{{ route('admin.quotes.show', $q) }}" class="text-skyblue font-medium">{{ $q->full_name }}</a></td>
                <td>{{ $q->phone }}</td>
                <td>{{ $q->service->title ?? '-' }}</td>
                <td><span class="px-2 py-1 rounded-full bg-slate-100 text-xs">{{ ucfirst($q->status) }}</span></td>
                <td>{{ $q->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="py-6 text-center text-slate-400">Aucune demande pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection