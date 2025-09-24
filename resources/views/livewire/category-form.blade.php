<form wire:submit="add">
    <div class="space-y-12">
        <div class="border-b border-white/10 pb-12">
            <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                <!-- Name -->
                <div class="sm:col-span-full">
                    <label for="name" class="block text-sm/6 font-medium text-white">Nombre de la categoría</label>
                    <div class="mt-2">
                        <input
                            wire:model="name"
                            id="name"
                            type="text"
                            name="name"
                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                            placeholder="Escribe el nombre de la categoría aquí..."
                            required
                            autofocus
                        />
                    </div>
                </div>

                <!-- Description -->
                <div class="sm:col-span-full">
                    <label
                        for="description"
                        class="block text-sm/6 font-medium text-white"
                    >Descripción de la categoría</label>
                    <div class="mt-2">
                        <input
                            wire:model="description"
                            id="description"
                            type="text"
                            name="description"
                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                            placeholder="Escribe la descripción de la categoría aquí..."
                            required
                            autofocus
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-x-6">
        <button
            wire:click="goHome"
            type="button"
            class="rounded-md text-sm/6 px-3 py-2 font-semibold text-white hover:bg-gray-700 cursor-pointer"
        >Cancelar</button>
        <button
            type="submit"
            class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500 hover:bg-indigo-700 cursor-pointer"
        >Crear</button>
    </div>
</form>
