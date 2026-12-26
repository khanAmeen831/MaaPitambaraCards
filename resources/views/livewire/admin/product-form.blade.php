<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Your website / Manage content</div>
            <h1>{{ $editingId === null ? 'Add product' : 'Edit product' }}</h1>
            <p class="muted">Choose a category and subcategory, then enter the product details.</p>
        </div>
    </div>
    <div class="quick-links"><a class="quick-link" href="{{ route('admin.products') }}" wire:navigate>&larr; Back to products</a></div>

    <section class="card">
        <div class="section-heading">
            <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 7 12 3l8 4v10l-8 4-8-4zM4 7l8 4 8-4M12 11v10"/></svg></span>
            <div><h2>{{ $editingId === null ? 'Add product' : 'Edit product' }}</h2><p class="muted">Choose a category and subcategory, then enter the product details.</p></div>
        </div>
        <form wire:submit="save" wire:key="product-form-{{ $formKey }}">
            <div class="slider-fields">
                <div class="field">
                    <label for="product-category">Category</label>
                    <select id="product-category" wire:model.live="category_id" required>
                        <option value="">Select an active category</option>
                        @if ($editingId !== null && $category_id !== '' && ! $categories->contains('id', (int) $category_id))
                            <option value="{{ $category_id }}" disabled>{{ $currentCategoryName }} (unavailable; select another)</option>
                        @endif
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="product-subcategory">Subcategory</label>
                    <select id="product-subcategory" wire:model="subcategory_id" required @disabled($category_id === '')>
                        <option value="">Select an active subcategory</option>
                        @if ($editingId !== null && $subcategory_id !== '' && ! $subcategories->contains('id', (int) $subcategory_id))
                            <option value="{{ $subcategory_id }}" disabled>{{ $currentSubcategoryName }} (unavailable; select another)</option>
                        @endif
                        @foreach ($subcategories as $subcategory)
                            <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                        @endforeach
                    </select>
                    @error('subcategory_id') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="product-name">Product name</label>
                    <input id="product-name" type="text" wire:model="name" maxlength="255" required>
                    @error('name') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="product-sku">SKU</label>
                    <input id="product-sku" type="text" wire:model="sku" maxlength="100" required>
                    @if ($editingId === null)
                        <p class="muted slider-help">A SKU is suggested automatically, or enter your own. Deleted product SKUs may be reused.</p>
                    @else
                        <p class="muted slider-help">You can change this SKU. It must be unique among active products.</p>
                    @endif
                    @error('sku') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="field slider-wide">
                    <label for="product-description">Description</label>
                    <textarea id="product-description" wire:model="description" rows="4" maxlength="10000" required></textarea>
                    @error('description') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="product-section">
                <h3>Specifications</h3>
                <p class="muted">Add labels and values, such as material, finish, or printing method.</p>
                @error('specifications') <p class="error" role="alert">{{ $message }}</p> @enderror
                @foreach ($specifications as $key => $specification)
                    <div class="product-row product-row-two" wire:key="specification-{{ $formKey }}-{{ $key }}">
                        <div class="field">
                            <label for="spec-label-{{ $key }}">Label</label>
                            <input id="spec-label-{{ $key }}" wire:model="specifications.{{ $key }}.label" maxlength="255" required>
                            @error("specifications.$key.label") <p class="error" role="alert">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label for="spec-value-{{ $key }}">Value</label>
                            <input id="spec-value-{{ $key }}" wire:model="specifications.{{ $key }}.value" maxlength="1000" required>
                            @error("specifications.$key.value") <p class="error" role="alert">{{ $message }}</p> @enderror
                        </div>
                        <button class="text-button danger" type="button" wire:click="removeSpecification({{ $key }})" aria-label="Remove specification {{ $loop->iteration }}">Remove</button>
                    </div>
                @endforeach
                <button class="text-button product-add" type="button" wire:click="addSpecification">+ Add specification</button>
            </div>

            <div class="product-section">
                <h3>Variants (optional)</h3>
                <p class="muted">Add each variant value separately and upload its image. Use the same label to group choices, such as Color: Red and Color: Blue. Existing images are kept unless replaced.</p>
                @error('variants') <p class="error" role="alert">{{ $message }}</p> @enderror
                @foreach ($variants as $key => $variant)
                    <div class="product-row product-row-three" wire:key="variant-{{ $formKey }}-{{ $key }}">
                        <div class="field">
                            <label for="variant-label-{{ $key }}">Variant label</label>
                            <input id="variant-label-{{ $key }}" wire:model="variants.{{ $key }}.label" maxlength="255" required>
                            @error("variants.$key.label") <p class="error" role="alert">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label for="variant-value-{{ $key }}">Variant value</label>
                            <input id="variant-value-{{ $key }}" wire:model="variants.{{ $key }}.value" maxlength="1000" required>
                            @error("variants.$key.value") <p class="error" role="alert">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label for="variant-image-{{ $key }}">Variant image</label>
                            <input id="variant-image-{{ $key }}" type="file" wire:model="variantImages.{{ $key }}" accept="image/*">
                            <p class="muted slider-help">Required for new or changed variants; leave blank to keep the current image.</p>
                            <p class="muted slider-help" wire:loading wire:target="variantImages.{{ $key }}">Uploading variant image...</p>
                            @error("variantImages.$key") <p class="error" role="alert">{{ $message }}</p> @enderror
                            @if ($variantImages[$key] ?? null)
                                <p class="muted slider-help">New image selected: {{ $variantImages[$key]->getClientOriginalName() }}</p>
                            @elseif (! empty($variant['image']))
                                <div class="product-image-list">
                                    <div class="product-image-item">
                                        <img src="{{ asset('storage/'.$variant['image']) }}" alt="Current image for {{ $variant['label'] }} {{ $variant['value'] }}">
                                        <span class="muted">Current variant image</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <button class="text-button danger" type="button" wire:click="removeVariant({{ $key }})" aria-label="Remove variant {{ $loop->iteration }}">Remove</button>
                    </div>
                @endforeach
                <button class="text-button product-add" type="button" wire:click="addVariant">+ Add variant</button>
            </div>

            <div class="product-section">
                <h3>Available options / sizes</h3>
                <p class="muted">Add each available option or size separately.</p>
                @error('options') <p class="error" role="alert">{{ $message }}</p> @enderror
                @foreach ($options as $key => $option)
                    <div class="product-row product-row-one" wire:key="option-{{ $formKey }}-{{ $key }}">
                        <div class="field">
                            <label for="product-option-{{ $key }}">Option / size</label>
                            <input id="product-option-{{ $key }}" wire:model="options.{{ $key }}" maxlength="255" required>
                            @error("options.$key") <p class="error" role="alert">{{ $message }}</p> @enderror
                        </div>
                        <button class="text-button danger" type="button" wire:click="removeOption({{ $key }})" aria-label="Remove option {{ $loop->iteration }}">Remove</button>
                    </div>
                @endforeach
                <button class="text-button product-add" type="button" wire:click="addOption">+ Add option / size</button>
            </div>

            <div class="product-section">
                <h3>Bulk quantity pricing tiers</h3>
                <p class="muted">Enter each quantity slab, unit price or custom quote, and savings label.</p>
                @error('pricing_tiers') <p class="error" role="alert">{{ $message }}</p> @enderror
                @foreach ($pricing_tiers as $key => $tier)
                    <div class="product-row product-row-three" wire:key="tier-{{ $formKey }}-{{ $key }}">
                        <div class="field">
                            <label for="tier-slab-{{ $key }}">Quantity slab</label>
                            <input id="tier-slab-{{ $key }}" wire:model="pricing_tiers.{{ $key }}.slab" maxlength="255" placeholder="e.g. 25 - 99 pcs" required>
                            @error("pricing_tiers.$key.slab") <p class="error" role="alert">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label for="tier-price-{{ $key }}">Est. unit price</label>
                            <input id="tier-price-{{ $key }}" wire:model="pricing_tiers.{{ $key }}.price" maxlength="255" placeholder="e.g. &#8377;45 or Custom Quote" required>
                            @error("pricing_tiers.$key.price") <p class="error" role="alert">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label for="tier-savings-{{ $key }}">Savings</label>
                            <input id="tier-savings-{{ $key }}" wire:model="pricing_tiers.{{ $key }}.savings" maxlength="255" placeholder="e.g. Save 22%" required>
                            @error("pricing_tiers.$key.savings") <p class="error" role="alert">{{ $message }}</p> @enderror
                        </div>
                        <button class="text-button danger" type="button" wire:click="removeTier({{ $key }})" aria-label="Remove pricing tier {{ $loop->iteration }}">Remove</button>
                    </div>
                @endforeach
                <button class="text-button product-add" type="button" wire:click="addTier">+ Add pricing tier</button>
            </div>

            <div class="product-section">
                <h3>Product images</h3>
                <div class="field">
                    <label for="product-images">Upload images</label>
                    <input id="product-images" type="file" wire:model="images" accept="image/*" multiple>
                    <p class="muted slider-help">Add at least one product image or variant image. Each image may be up to 5 MB; SVG files are not supported.</p>
                    <p class="muted slider-help" wire:loading wire:target="images">Uploading images...</p>
                    @error('images') <p class="error" role="alert">{{ $message }}</p> @enderror
                    @foreach ($errors->get('images.*') as $imageErrors)
                        @foreach ($imageErrors as $imageError) <p class="error" role="alert">{{ $imageError }}</p> @endforeach
                    @endforeach
                </div>
                @if (count($existingImages))
                    <div class="product-image-list">
                        @foreach ($existingImages as $image)
                            <div class="product-image-item" wire:key="product-image-{{ $image['id'] }}">
                                <img src="{{ asset('storage/'.$image['path']) }}" alt="Current product image">
                                @if (in_array($image['id'], $removed_image_ids, true))
                                    <span class="muted">Will be removed</span>
                                    <button class="text-button" type="button" wire:click="undoRemoveImage({{ $image['id'] }})">Undo</button>
                                @else
                                    <button class="text-button danger" type="button" wire:click="removeImage({{ $image['id'] }})">Remove image</button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="actions form-actions">
                <button class="button" type="submit" wire:loading.attr="disabled" wire:target="images,save">{{ $editingId === null ? 'Add product' : 'Save changes' }}</button>
                <a class="text-button" href="{{ route('admin.products') }}" wire:navigate>Cancel</a>
            </div>
        </form>
    </section>

</div>
