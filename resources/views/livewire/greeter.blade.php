<div>
    <div>
        Hello, {{ $name }}
    </div>
    <form wire:submit="changeName()">
        <div class="mt-2">
            <input
                id="newName"
                type="text"
                class="block w-full p-4 border rounded-md bg-gray-700 text-white"
                wire:model.live.debounce="name"
            />
        </div>
        <div class="mt-2">
            <button class="text-white font-medium rounded-md px-4 py-2 bg-blue-600"
                wire:click="changeName()"
            >
                Greet
            </button>
        </div>
    </form>
</div>
