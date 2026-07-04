@extends('layouts.admin')
@section('title', 'Demandes de devis')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-left">
            <tr>
                <th class="py-3 px-4">Nom</th><th>Contact</th><th>Service</th><th>Statut</th><th>WhatsApp</th><th>Date</th><th class="text-right px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($quotes as $q)
            <tr class="border-t">
                <td class="py-3 px-4 font-medium text-navy">{{ $q->full_name }}</td>
                <td>{{ $q->phone }}<br><span class="text-slate-400 text-xs">{{ $q->email }}</span></td>
                <td>{{ $q->service->title ?? '-' }}</td>
                <td>
                    <span class="px-2 py-1 rounded-full text-xs
                        {{ $q->status === 'nouveau' ? 'bg-amber-100 text-amber-700' : ($q->status === 'contacte' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700') }}">
                        {{ ucfirst($q->status) }}
                    </span>
                </td>
                <td>
                    @if ($q->whatsapp_sent)
                        <i class="bi bi-check-circle-fill text-green-500" title="Envoyé automatiquement"></i>
                    @else
                        <i class="bi bi-exclamation-circle-fill text-amber-500" title="Non envoyé"></i>
                    @endif
                </td>
                <td>{{ $q->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-right px-4 space-x-2">
                    <a href="{{ route('admin.quotes.show', $q) }}" class="text-skyblue"><i class="bi bi-eye"></i></a>
                    <form action="{{ route('admin.quotes.destroy', $q) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette demande ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="py-6 text-center text-slate-400">Aucune demande de devis.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $quotes->links() }}</div>
@endsection