@php $r = $realisation ?? null; @endphp
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Titre du projet *</label>
        <input type="text" name="title" value="{{ old('title', $r->title ?? '') }}" required class="w-full rounded-xl border-slate-200 px-4 py-3">
    </div>
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Client</label>
        <input type="text" name="client_name" value="{{ old('client_name', $r->client_name ?? '') }}" class="w-full rounded-xl border-slate-200 px-4 py-3">
    </div>
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Catégorie</label>
        <input type="text" name="category" value="{{ old('category', $r->category ?? '') }}" placeholder="Site web, Application mobile, Design..." class="w-full rounded-xl border-slate-200 px-4 py-3">
    </div>
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Date de réalisation</label>
        <input type="date" name="completion_date" value="{{ old('completion_date', optional($r->completion_date ?? null)->format('Y-m-d')) }}" class="w-full rounded-xl border-slate-200 px-4 py-3">
    </div>
</div>
<div>
    <label class="block text-sm font-semibold text-navy mb-2">Description</label>
    <textarea name="description" rows="4" class="w-full rounded-xl border-slate-200 px-4 py-3">{{ old('description', $r->description ?? '') }}</textarea>
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Lien du projet</label>
        <input type="url" name="project_url" value="{{ old('project_url', $r->project_url ?? '') }}" placeholder="https://..." class="w-full rounded-xl border-slate-200 px-4 py-3">
    </div>
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Image de couverture</label>
        <input type="file" name="cover_image" accept="image/*" class="w-full rounded-xl border-slate-200 px-4 py-2.5">
        @if (!empty($r) && $r->cover_image)
            <img src="{{ asset('storage/' . $r->cover_image) }}" class="w-20 h-20 object-cover rounded-lg mt-2">
        @endif
    </div>
</div>
<div class="flex gap-6">
    <label class="flex items-center gap-2">
        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $r->is_featured ?? false) ? 'checked' : '' }}>
        <span class="text-sm text-slate-600">Mettre en avant sur la page d'accueil</span>
    </label>
    <label class="flex items-center gap-2">
        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $r->is_published ?? true) ? 'checked' : '' }}>
        <span class="text-sm text-slate-600">Publié sur le site</span>
    </label>
</div>
<div>
    <label class="block text-sm font-semibold text-navy mb-2">Ordre d'affichage</label>
    <input type="number" name="order" value="{{ old('order', $r->order ?? 0) }}" class="w-full rounded-xl border-slate-200 px-4 py-3">
</div>