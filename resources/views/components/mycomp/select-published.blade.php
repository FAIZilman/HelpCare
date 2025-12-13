@props(['label' => 'This is Label', 'error', 'attrs' => 'kategoris', 'edit' => false, 'selectPublished' => null])
<div class="text-gray-800">
    <label for="{{ $label }}" class="block mb-2.5 text-sm font-medium text-heading">{{ $label }}</label>
    <select id="{{ $label }}"
        class="block w-full px-3 py-2.5 bg-white border border-slate-300  text-heading text-sm rounded-md focus:ring-0 focus:outline-none focus:border-gray-500 shadow-xs placeholder:text-body  @error($error) border-red-500 @enderror"
        {{ $attributes }}>
        <option value="draft" @if ($selectPublished=='draft' ) selected @endif>Draft</option>
        <option value="published" @if ($selectPublished=='published' ) selected @endif>Published</option>
        {{-- @foreach ($kategoriobats as $kategoriobat)
        <option value="{{ $kategoriobat->id }}">{{ $kategoriobat->nama_kategori }}</option>
        @endforeach --}}
    </select>
    @error($error)
    <p class="mt-2.5 text-xs text-red-500">{{ $message }}</p>
    @enderror
</div>