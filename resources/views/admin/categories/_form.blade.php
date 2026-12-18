@php $category = $category ?? null; @endphp

<div class="field">
    <label class="label">Nom</label>
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required class="input">
    @error('name') <p class="err">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label class="label">Description</label>
    <textarea name="description" rows="3" class="textarea">{{ old('description', $category->description ?? '') }}</textarea>
</div>

<div class="field">
    <label class="label">Image</label>
    @if ($category && $category->image)
        <img src="{{ asset($category->image) }}" class="thumb-sm" style="width:80px;height:80px;margin-bottom:10px" alt="">
    @endif
    <input type="file" name="image" accept="image/*" class="input" style="padding:9px">
    @error('image') <p class="err">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label class="label">Position (ordre d'affichage)</label>
    <input type="number" name="position" value="{{ old('position', $category->position ?? 0) }}" min="0" class="input" style="max-width:160px">
</div>

<div class="field">
    <label class="check">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
        Catégorie active (visible sur la boutique)
    </label>
</div>