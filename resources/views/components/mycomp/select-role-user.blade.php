@props(['label' => 'This is Label', 'error'])
<div class="text-white">
    <label for="{{ $label }}" class="block mb-2.5 text-sm font-medium text-heading">{{ $label }}</label>
    <select id="{{ $label }}"
        class="block w-full px-3 py-2.5 bg-[#3c3c3c] border border-[#3f3f48]  text-heading text-sm rounded-md focus:ring-0 focus:outline-none focus:border-gray-500 shadow-xs placeholder:text-body  @error($error) border-red-500 @enderror"
        {{ $attributes }}>
        <option value="user">User</option>
        <option value="dokter">Dokter</option>
        <option value="admin">Admin</option>
    </select>
    @error($error)
    <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
    @enderror
</div>