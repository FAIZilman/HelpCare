@props(['message' => 'Success', 'textColor' => 'text-green-200', 'bgColor' => 'bg-green-800/80'])
<div class="inline-block w-fit text-xs font-semibold rounded-lg px-2.5 py-1.5 {{ $textColor }} {{ $bgColor }}"
    role="alert">
    {{ $message }}
</div>