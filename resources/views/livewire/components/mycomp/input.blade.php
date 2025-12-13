@props(['label' => 'This is Label', 'error'])
<div class="">
    <label label="{{ $label }}" class="block mb-2.5 text-sm font-medium text-heading">{{ $label }}</label>
    <input id="{{ $label }}"
        class="bg-[#3c3c3c] border  text-heading text-sm rounded-md focus:ring-0 focus:outline-none focus:border-gray-500 block w-full px-3 py-2.5 shadow-xs placeholder:text-body border-[#505050] @error($error) border-red-500 @enderror"
        {{ $attributes }} />
    @error($error)
    <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
    @enderror
</div>