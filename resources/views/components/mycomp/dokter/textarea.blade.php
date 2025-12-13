@props(['label' => 'This is Label', 'error'])
<div>

    <label for="{{ $label }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    <textarea id="{{ $label }}" rows="3"
        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2 @error($error) border-red-500 @enderror"
        {{ $attributes }}></textarea>
    @error($error)
    <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
    @enderror
</div>