@extends('layouts.admin')
@section('title', 'Ajouter une réalisation')

@section('content')
<form action="{{ route('admin.realisations.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100 max-w-2xl space-y-5">
    @csrf
    @include('admin.realisations._form')
    <button class="px-6 py-3 rounded-xl bg-skyblue text-white font-semibold hover:bg-navy transition">Enregistrer</button>
</form>
@endsection