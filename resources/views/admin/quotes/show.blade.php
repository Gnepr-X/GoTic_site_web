@extends('layouts.admin')
@section('title', 'Détail de la demande')

@section('content')
<div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100 max-w-2xl space-y-4">
    <div class="grid grid-cols-2 gap-4 text-sm">
        <div><span class="text-slate-400">Nom :</span> <span class="font-medium text-navy">{{ $quote->full_name }}</span></div>
        <div><span class="text-slate-400">Téléphone :</span> {{ $quote->phone }}</div>
        <div><span class="text-slate-400">Email :</span> {{ $quote->email }}</div>
        <div><span class="text-slate-400">Société :</span> {{ $quote->company ?? '-' }}</div>
        <div><span class="text-slate-400">Service :</span> {{ $quote->service->title ?? '-' }}</div>
        <div><span class="text-slate-400">Reçu le :</span> {{ $quote->created_at->format('d/m/Y H:i') }}</div>
    </div>
    <div>
        <span class="text-slate-400 text-sm">Message :</span>
        <p class="mt-1 bg-slate-50 rounded-xl p-4 text-slate-700">{{ $quote->message }}</p>
    </div>

    <form action="{{ route('admin.quotes.status', $quote) }}" method="POST" class="flex items-center gap-3">
        @csrf @method('PATCH')
        <select name="status" class="rounded-xl border-slate-200 px-4 py-2.5 text-sm">
            @foreach (['nouveau' => 'Nouveau', 'contacte' => 'Contacté', 'cloture' => 'Clôturé'] as $val => $label)
                <option value="{{ $val }}" @selected($quote->status === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="px-5 py-2.5 rounded-xl bg-skyblue text-white text-sm font-semibold hover:bg-navy transition">Mettre à jour</button>
        <a href="https://wa.me/{{ $quote->phone }}" target="_blank" class="px-5 py-2.5 rounded-xl bg-green-500 text-white text-sm font-semibold hover:bg-green-600 transition ml-auto">
            <i class="bi bi-whatsapp mr-1"></i> Contacter sur WhatsApp
        </a>
    </form>
</div>
@endsection