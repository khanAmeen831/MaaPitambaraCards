<div>
    <div class="page-heading">
        <div>
            <div class="eyebrow">Settings / Your website</div>
            <h1>About page</h1>
            <p class="muted">Manage the content displayed on your About page.</p>
        </div>
    </div>

    @if ($message) <div class="success {{ $warning ? 'warning' : '' }}" role="status">{{ $message }}</div> @endif

    <form wire:submit="save">
        <section class="card">
            <h2>Our story</h2>
            <div class="slider-fields">
                @foreach (['story_label' => 'Top label', 'story_heading' => 'Heading'] as $field => $label)
                    <div class="field" wire:key="about-{{ $field }}">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <input id="{{ $field }}" type="text" wire:model="content.{{ $field }}" required>
                        @error('content.'.$field) <p class="error" role="alert">{{ $message }}</p> @enderror
                    </div>
                @endforeach
                <div class="field slider-wide">
                    <label for="story_description">Story description</label>
                    <textarea id="story_description" wire:model="content.story_description" rows="4" maxlength="2000" required></textarea>
                    @error('content.story_description') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="field slider-wide">
                    <div class="current-image">
                        <img src="{{ $currentStoryImage ? asset('storage/'.$currentStoryImage) : asset('customer/images/identity.jpg') }}" alt="Current Our story background image">
                    </div>
                    <label for="story-image">Our story background image (maximum 5 MB)</label>
                    <input id="story-image" type="file" accept="image/*" wire:model="storyImage" wire:key="story-image-{{ $imageInputKey }}">
                    <span wire:loading wire:target="storyImage">Uploading background image...</span>
                    @error('storyImage') <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="card">
            <h2>Statistics</h2>
            <div class="slider-fields">
                @for ($i = 0; $i < 4; $i++)
                    <div class="field" wire:key="stat-{{ $i }}">
                        <label for="stat-value-{{ $i }}">Statistic {{ $i + 1 }} value</label>
                        <input id="stat-value-{{ $i }}" type="text" wire:model="content.stats.{{ $i }}.value" maxlength="50" required>
                        @error('content.stats.'.$i.'.value') <p class="error" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="stat-label-{{ $i }}">Statistic {{ $i + 1 }} label</label>
                        <input id="stat-label-{{ $i }}" type="text" wire:model="content.stats.{{ $i }}.label" maxlength="100" required>
                        @error('content.stats.'.$i.'.label') <p class="error" role="alert">{{ $message }}</p> @enderror
                    </div>
                @endfor
                @error('content.stats') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="card">
            <h2>Mission and quality promise</h2>
            <div class="field">
                <label for="mission_heading">Heading</label>
                <input id="mission_heading" type="text" wire:model="content.mission_heading" maxlength="255" required>
                @error('content.mission_heading') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="mission_description">Description</label>
                <textarea id="mission_description" wire:model="content.mission_description" rows="4" maxlength="2000" required></textarea>
                @error('content.mission_description') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            @for ($i = 0; $i < 3; $i++)
                <div class="field" wire:key="highlight-{{ $i }}">
                    <label for="highlight-{{ $i }}">Highlight {{ $i + 1 }}</label>
                    <input id="highlight-{{ $i }}" type="text" wire:model="content.highlights.{{ $i }}" maxlength="255" required>
                    @error('content.highlights.'.$i) <p class="error" role="alert">{{ $message }}</p> @enderror
                </div>
            @endfor
            @error('content.highlights') <p class="error" role="alert">{{ $message }}</p> @enderror
        </section>

        <section class="card">
            <h2>Image and caption</h2>
            <div class="current-image">
                <img src="{{ $currentImage ? asset('storage/'.$currentImage) : asset('customer/logo.webp') }}" alt="Current About page image">
            </div>
            <div class="field">
                <label for="about-image">Replace image (maximum 5 MB)</label>
                <input id="about-image" type="file" accept="image/*" wire:model="image" wire:key="about-image-{{ $imageInputKey }}">
                <span wire:loading wire:target="image">Uploading image...</span>
                @error('image') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="image_alt">Image description for accessibility</label>
                <input id="image_alt" type="text" wire:model="content.image_alt" maxlength="255" required>
                @error('content.image_alt') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="field">
                <label for="image_caption">Caption</label>
                <textarea id="image_caption" wire:model="content.image_caption" rows="3" maxlength="1000" required></textarea>
                @error('content.image_caption') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
        </section>
        <div class="actions">
            <button class="button" type="submit" wire:loading.attr="disabled" wire:target="save,storyImage,image">Save About page</button>
        </div>
    </form>
</div>
