@props(['label' => 'This is Label', 'error'])
<div class="">
    <label for="{{ $label }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    <input id="{{ $label }}"
        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2 @error($error) border-red-500 @enderror"
        {{ $attributes }} />
    @error($error)
    <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
    @enderror
</div>