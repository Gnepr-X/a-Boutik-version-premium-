<script>
    let variantIndex = {{ $product && $product->has_variants ? $product->variants->count() : 0 }};

    function toggleVariants(checked) {
        document.getElementById('variants-block').classList.toggle('hidden', !checked);
        document.getElementById('simple-stock-block').classList.toggle('hidden', checked);
    }

    function addVariantRow() {
        const tbody = document.getElementById('variants-tbody');
        const row = document.createElement('tr');
        row.className = 'variant-row';
        row.innerHTML = `
            <td><input type="text" name="variants[${variantIndex}][size]" class="input" placeholder="ex: M"></td>
            <td><input type="text" name="variants[${variantIndex}][color]" class="input" placeholder="ex: Rouge"></td>
            <td><input type="number" name="variants[${variantIndex}][price_override]" min="0" class="input"></td>
            <td><input type="number" name="variants[${variantIndex}][stock]" min="0" required value="0" class="input"></td>
            <td style="text-align:center"><input type="checkbox" name="variants[${variantIndex}][is_active]" value="1" checked style="width:18px;height:18px;accent-color:var(--accent)"></td>
            <td><button type="button" onclick="this.closest('tr').remove()" class="link link-danger">Retirer</button></td>
        `;
        tbody.appendChild(row);
        variantIndex++;
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleVariants(document.getElementById('has_variants').checked);
    });
</script>