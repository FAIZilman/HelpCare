<div>
    <div x-data="{ show: @entangle('message').defer }" x-show="show" x-transition
        x-init="$watch('show', value => { if (!value) @this.message = null })" :class="{
        'bg-green-500': '{{ $type }}' === 'success',
        'bg-red-500': '{{ $type }}' === 'error',
        'bg-yellow-500': '{{ $type }}' === 'warning'
    }" class="fixed top-5 right-5 z-50 text-white p-3 rounded" x-text="show"></div>

    <script>
        // listener global tanpa $this->id
    window.addEventListener('flash-message', event => {
        // ambil instance pertama dari FlashMessage component
        const flashComponent = document.querySelector('[wire\\:id]');
        if (!flashComponent) return;

        Livewire.find(flashComponent.getAttribute('wire:id'))
            .call('showMessage', event.detail.message, event.detail.type);
    });

    // otomatis reset setelah 3 detik
    window.addEventListener('flash-message-clear', () => {
        const flashComponent = document.querySelector('[wire\\:id]');
        if (!flashComponent) return;

        setTimeout(() => {
            Livewire.find(flashComponent.getAttribute('wire:id')).set('message', null);
        }, 3000);
    });
    </script>

</div>