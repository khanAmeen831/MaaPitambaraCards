<div>
    <div class="eyebrow">Your website / Slider management</div>
    <h1>Slider details</h1>
    <p class="muted">Review the slide text and image.</p>
    <div class="quick-links"><a class="quick-link" href="{{ route('admin.sliders') }}" wire:navigate>&larr; Back to sliders</a></div>

    <section class="card">
        <div class="section-heading">
            <span class="section-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8" cy="9" r="1.5"/><path d="m4 17 5-5 4 4 3-3 4 4"/></svg></span>
            <div><h2>Slide preview</h2><p class="muted">A preview of the saved slide.</p></div>
        </div>
        <p class="muted">Category: {{ $slider->category->name }}@if ($slider->category->trashed()) (deleted) @elseif (! $slider->category->is_active) (inactive) @endif</p>
        <div class="slider-preview" style="margin-top: 20px;">
            <img src="{{ asset('storage/'.$slider->image_path) }}" alt="">
            <div class="slider-preview-content">
                <span class="slider-preview-label">{{ $slider->label }}</span>
                <h2>{{ $slider->heading }}</h2>
                <p>{{ $slider->sub_heading }}</p>
                <span class="button">{{ $slider->button_text }}</span>
            </div>
        </div>
    </section>
</div>
