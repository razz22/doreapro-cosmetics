<div class="card mt-3 rest-part show-for-physical-product">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fi fi-sr-paint-brush"></i>
        <h3 class="mb-0">{{ translate('Product Shades') }}</h3>
    </div>
    <div class="card-body">
        <p class="text-muted mb-3">{{ translate('Add shade colors with images. Customers can click a shade to preview its image.') }}</p>

        <div id="shade-list">
            @isset($product)
                @foreach($product->shades as $index => $shade)
                    <div class="shade-item border rounded p-3 mb-3" data-index="{{ $index }}">
                        <input type="hidden" name="shade_ids[]" value="{{ $shade->id }}">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">{{ translate('Shade Name') }}</label>
                                <input type="text" name="shade_names[]" class="form-control" placeholder="e.g. 705 Coral Star" value="{{ $shade->name }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">{{ translate('Color') }}</label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="color" name="shade_colors[]" class="form-control form-control-color" value="{{ $shade->color_code }}" style="width:60px;height:38px;" title="{{ translate('Pick shade color') }}">
                                    <input type="text" name="shade_color_texts[]" class="form-control shade-color-text" value="{{ $shade->color_code }}" placeholder="#FF0000" maxlength="20">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">{{ translate('Shade Image') }}</label>
                                <div class="shade-image-preview d-flex align-items-center gap-2">
                                    @if($shade->image)
                                        <img src="{{ $shade->image_full_url }}" class="shade-existing-img rounded" width="50" height="50" style="object-fit:cover;">
                                        <input type="hidden" name="shade_existing_images[]" value="{{ $shade->image }}">
                                    @else
                                        <input type="hidden" name="shade_existing_images[]" value="">
                                    @endif
                                    <input type="file" name="shade_images[]" class="form-control" accept="image/*" style="max-width:220px;">
                                </div>
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-danger icon-btn remove-shade-btn">
                                    <i class="fi fi-rr-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endisset
        </div>

        <button type="button" class="btn btn-outline-primary" id="add-shade-btn">
            <i class="fi fi-rr-plus me-1"></i> {{ translate('Add Shade') }}
        </button>
    </div>
</div>

<script>
(function () {
    let shadeIndex = {{ isset($product) ? $product->shades->count() : 0 }};

    document.getElementById('add-shade-btn').addEventListener('click', function () {
        const container = document.getElementById('shade-list');
        const div = document.createElement('div');
        div.className = 'shade-item border rounded p-3 mb-3';
        div.dataset.index = shadeIndex;
        div.innerHTML = `
            <input type="hidden" name="shade_ids[]" value="">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">{{ translate('Shade Name') }}</label>
                    <input type="text" name="shade_names[]" class="form-control" placeholder="e.g. 705 Coral Star">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ translate('Color') }}</label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="color" name="shade_colors[]" class="form-control form-control-color shade-color-picker" value="#FF0000" style="width:60px;height:38px;">
                        <input type="text" name="shade_color_texts[]" class="form-control shade-color-text" value="#FF0000" placeholder="#FF0000" maxlength="20">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ translate('Shade Image') }}</label>
                    <input type="hidden" name="shade_existing_images[]" value="">
                    <input type="file" name="shade_images[]" class="form-control" accept="image/*">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-danger icon-btn remove-shade-btn">
                        <i class="fi fi-rr-trash"></i>
                    </button>
                </div>
            </div>`;
        container.appendChild(div);
        shadeIndex++;
        bindShadeEvents(div);
    });

    function bindShadeEvents(scope) {
        scope.querySelector('.remove-shade-btn').addEventListener('click', function () {
            scope.remove();
        });
        const picker = scope.querySelector('.shade-color-picker');
        const textInput = scope.querySelector('.shade-color-text');
        if (picker && textInput) {
            picker.addEventListener('input', function () { textInput.value = this.value; });
            textInput.addEventListener('input', function () { if (/^#[0-9A-Fa-f]{3,6}$/.test(this.value)) picker.value = this.value; });
        }
    }

    // Bind on existing items
    document.querySelectorAll('.shade-item').forEach(function (item) {
        const removeBtn = item.querySelector('.remove-shade-btn');
        if (removeBtn) {
            removeBtn.addEventListener('click', function () { item.remove(); });
        }
        const picker = item.querySelector('input[type="color"]');
        const textInput = item.querySelector('.shade-color-text');
        if (picker && textInput) {
            picker.addEventListener('input', function () { textInput.value = this.value; });
            textInput.addEventListener('input', function () { if (/^#[0-9A-Fa-f]{3,6}$/.test(this.value)) picker.value = this.value; });
        }
    });
})();
</script>
