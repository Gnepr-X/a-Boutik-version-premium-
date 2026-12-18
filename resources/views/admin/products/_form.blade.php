@php $product = $product ?? null; @endphp

<div class="grid-2">
    <div class="field">
        <label class="label">Catégorie</label>
        <select name="category_id" required class="select">
            <option value="">— Choisir —</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="err">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label class="label">Prix de base (FCFA)</label>
        <input type="number" step="1" min="0" name="base_price" value="{{ old('base_price', $product->base_price ?? '') }}" required class="input">
        @error('base_price') <p class="err">{{ $message }}</p> @enderror
    </div>
</div>

<div class="field">
    <label class="label">Nom du produit</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required class="input">
    @error('name') <p class="err">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label class="label">Description</label>
    <textarea name="description" rows="4" class="textarea">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div style="display:flex;gap:28px;flex-wrap:wrap">
    <label class="check">
        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
        Produit actif
    </label>
    <label class="check">
        <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
        Mettre en avant (coup de cœur)
    </label>
</div>

<hr class="section-sep">

{{-- ===== IMAGES ===== --}}
<div>
    <h3 class="card-title">Images du produit</h3>

    @if ($product && $product->images->isNotEmpty())
        <div class="img-grid">
            @foreach ($product->images as $image)
                <div class="img-item">
                    <img src="{{ asset($image->image_path) }}" alt="">
                    <label>
                        <input type="radio" name="primary_image" value="{{ $image->id }}" {{ $image->is_primary ? 'checked' : '' }}>
                        Principale
                    </label>
                    <label style="color:var(--danger)">
                        <input type="checkbox" name="delete_images[]" value="{{ $image->id }}">
                        Supprimer
                    </label>
                </div>
            @endforeach
        </div>
    @endif

    <label class="label">Ajouter des images</label>
    <input type="file" name="new_images[]" accept="image/*" multiple class="input" style="padding:9px">
    <p class="hint">La première image ajoutée devient principale si aucune n'est déjà définie.</p>
    @error('new_images.*') <p class="err">{{ $message }}</p> @enderror
</div>

<hr class="section-sep">

{{-- ===== VARIANTES / STOCK ===== --}}
<div>
    <h3 class="card-title">Stock & variantes</h3>

    <label class="check" style="margin-bottom:18px">
        <input type="checkbox" name="has_variants" id="has_variants" value="1"
               {{ old('has_variants', $product->has_variants ?? false) ? 'checked' : '' }}
               onchange="toggleVariants(this.checked)">
        Ce produit a des variantes (taille / couleur)
    </label>

    {{-- Stock simple --}}
    <div id="simple-stock-block" class="field">
        <label class="label">Stock disponible</label>
        <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}" class="input" style="max-width:200px">
    </div>

    {{-- Variantes --}}
    <div id="variants-block" class="hidden">
        <div class="table-scroll" style="border:1px solid var(--line);border-radius:16px;padding:8px">
            <table class="var-table" id="variants-table">
                <thead>
                    <tr>
                        <th>Taille</th>
                        <th>Couleur</th>
                        <th>Prix spécifique</th>
                        <th>Stock</th>
                        <th>Active</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="variants-tbody">
                    @if ($product && $product->has_variants)
                        @foreach ($product->variants as $i => $variant)
                            <tr class="variant-row">
                                <td>
                                    <input type="hidden" name="variants[{{ $i }}][id]" value="{{ $variant->id }}">
                                    <input type="text" name="variants[{{ $i }}][size]" value="{{ $variant->size }}" class="input">
                                </td>
                                <td><input type="text" name="variants[{{ $i }}][color]" value="{{ $variant->color }}" class="input"></td>
                                <td><input type="number" name="variants[{{ $i }}][price_override]" value="{{ $variant->price_override }}" min="0" class="input"></td>
                                <td><input type="number" name="variants[{{ $i }}][stock]" value="{{ $variant->stock }}" min="0" required class="input"></td>
                                <td style="text-align:center"><input type="checkbox" name="variants[{{ $i }}][is_active]" value="1" {{ $variant->is_active ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--accent)"></td>
                                <td><button type="button" onclick="this.closest('tr').remove()" class="link link-danger">Retirer</button></td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <button type="button" onclick="addVariantRow()" class="btn btn-ghost btn-sm" style="margin-top:14px">+ Ajouter une variante</button>
        <p class="hint">Le prix spécifique est optionnel : s'il est vide, le prix de base du produit s'applique.</p>
    </div>
</div>