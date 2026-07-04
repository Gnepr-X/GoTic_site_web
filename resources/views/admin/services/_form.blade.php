@php $s = $service ?? null; @endphp
<div>
    <label class="block text-sm font-semibold text-navy mb-2">Titre *</label>
    <input type="text" name="title" value="{{ old('title', $s->title ?? '') }}" required class="w-full rounded-xl border-slate-200 px-4 py-3">
</div>
<div>
    <label class="block text-sm font-semibold text-navy mb-2">Description</label>
    <textarea name="description" rows="3" class="w-full rounded-xl border-slate-200 px-4 py-3">{{ old('description', $s->description ?? '') }}</textarea>
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Icône (Bootstrap Icons)</label>
        <input type="text" name="icon" value="{{ old('icon', $s->icon ?? 'bi-code-slash') }}" placeholder="bi-globe" class="w-full rounded-xl border-slate-200 px-4 py-3">
        <p class="text-xs text-slate-400 mt-1">Voir la liste sur <a href="https://icons.getbootstrap.com" target="_blank" class="text-skyblue">icons.getbootstrap.com</a></p>
    </div>
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Ordre d'affichage</label>
        <input type="number" name="order" value="{{ old('order', $s->order ?? 0) }}" class="w-full rounded-xl border-slate-200 px-4 py-3">
    </div>
</div>
<label class="flex items-center gap-2">
    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $s->is_active ?? true) ? 'checked' : '' }}>
    <span class="text-sm text-slate-600">Service actif (visible sur le site)</span>
</label>