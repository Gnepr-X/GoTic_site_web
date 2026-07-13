@extends('layouts.admin')
@section('title', 'Modifier la réalisation')

@section('content')
<form action="{{ route('admin.realisations.update', $realisation) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100 max-w-2xl space-y-5">
    @csrf @method('PUT')
    @include('admin.realisations._form')
    <button class="px-6 py-3 rounded-xl bg-skyblue text-white font-semibold hover:bg-navy transition">Mettre à jour</button>
</form>
@endsection