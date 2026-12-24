<div>
    <label for="{{ $field }}" class="block text-xs font-semibold text-gray-600 mb-1">{{ $label }}</label>
    @if (($type ?? 'text') === 'textarea')
        <textarea id="{{ $field }}" wire:model="{{ $field }}" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm" @isset($placeholder) placeholder="{{ $placeholder }}" @endisset @if ($required ?? false) required @endif></textarea>
    @else
        <input id="{{ $field }}" wire:model="{{ $field }}" type="{{ $type ?? 'text' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm" @isset($placeholder) placeholder="{{ $placeholder }}" @endisset @if ($required ?? false) required @endif @if (($type ?? '') === 'number') min="1" @endif>
    @endif
    @error($field) <p class="text-red-700 text-sm mt-1">{{ $message }}</p> @enderror
</div>
