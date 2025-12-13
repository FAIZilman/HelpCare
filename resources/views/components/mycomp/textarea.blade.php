@props(['label' => 'This is Label', 'error'])
<div>

    <label for="{{ $label }}" class="block text-sm font-medium text-white">{{ $label }}</label>
    <textarea id="{{ $label }}" rows="3"
        class="mt-1 block w-full rounded-lg border border-[#505050] bg-[#3c3c3c] shadow-sm focus:border-gray-500  border p-2 @error($error) border-red-500 @enderror"
        {{ $attributes }}></textarea>
    @error($error)
    <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
    @enderror
</div>