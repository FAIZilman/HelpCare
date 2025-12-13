@props(['name' => 'Button'])
<button type="button" style="background-color: #fafafa"
    class="inline-flex items-center  text-black  bg-zinc-100 hover:bg-zinc-50  box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none rounded-md transition-all"
    {{ $attributes }}>
    {{ $name }}
</button>