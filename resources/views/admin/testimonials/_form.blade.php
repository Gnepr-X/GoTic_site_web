@php $t = $testimonial ?? null; @endphp
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Nom du client *</label>
        <input type="text" name="client_name" value="{{ old('client_name', $t->client_name ?? '') }}" required class="w-full rounded-xl border-slate-200 px-4 py-3">
    </div>
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Société</label>
        <input type="text" name="company" value="{{ old('company', $t->company ?? '') }}" class="w-full rounded-xl border-slate-200 px-4 py-3">
    </div>
</div>
<div>
    <label class="block text-sm font-semibold text-navy mb-2">Témoignage *</label>
    <textarea name="message" rows="4" required class="w-full rounded-xl border-slate-200 px-4 py-3">{{ old('message', $t->message ?? '') }}</textarea>
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Note (1 à 5) *</label>
        <select name="rating" class="w-full rounded-xl border-slate-200 px-4 py-3">
            @for ($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" @selected(old('rating', $t->rating ?? 5) == $i)>{{ $i }} étoile(s)</option>
            @endfor
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-navy mb-2">Photo</label>
        <input type="file" name="photo" accept="image/*" class="w-full rounded-xl border-slate-200 px-4 py-2.5">
    </div>
</div>
<label class="flex items-center gap-2">
    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $t->is_published ?? true) ? 'checked' : '' }}>
    <span class="text-sm text-slate-600">Publié sur le site</span>
</label>