<form wire:submit="add">
    <div class="space-y-12">
    <div class="border-b border-white/10 pb-12">
        <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
        <!-- Title -->
        <div class="sm:col-span-full">
            <label for="title" class="block text-sm/6 font-medium text-white">Título de la noticia</label>
            <div class="mt-2">
            <input
                wire:model="title"
                id="title"
                type="text"
                name="title"
                class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                placeholder="Escribe título de la noticia aquí..."
                required
                autofocus
            />
            </div>
        </div>

        <!-- Image -->
        <div class="sm:col-span-full">
            <label
                for="image"
                class="block text-sm/6 font-medium text-white"
            >Enlace de imágen</label>
            <div class="mt-2">
                <input
                    wire:model="image"
                    id="image"
                    type="text"
                    name="image"
                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                    placeholder="Escribe enlace de imágen aquí..."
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
            >Descripción de la noticia</label>
            <div class="mt-2">
                <input
                    wire:model="description"
                    id="description"
                    type="text"
                    name="description"
                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                    placeholder="Escribe la descripción de la noticia aquí..."
                    required
                    autofocus
                />
            </div>
        </div>

        <!-- Content -->
        <div class="col-span-full">
            <label
                for="content"
                class="block text-sm/6 font-medium text-white"
            >Contenido</label>
            <div class="mt-2">
                <textarea
                    wire:model="content"
                    id="content"
                    name="content"
                    rows="3"
                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                    autofocus
                    required
                ></textarea>
            </div>
            <p class="mt-3 text-sm/6 text-gray-400">Escribir el contenido de la noticia.</p>
        </div>

        <!-- Categories -->
        <div class="sm:col-span-full">
            <label for="category" class="block text-sm/6 font-medium text-white">Categoría de la noticia</label>
            <div class="mt-2 grid grid-cols-1">
                <select
                    wire:model="category_id"
                    id="category"
                    name="category"
                    class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white/5 py-1.5 pr-8 pl-3 text-base text-white outline-1 -outline-offset-1 outline-white/10 *:bg-gray-800 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                    required
                >
                    <option value="">Selecciona una categoría</option>
                    @foreach ($categories as $key => $cat)
                        <option
                            value="{{ $cat->id }}"
                            wire:key="{{ $cat->id }}"
                        >{{ $cat->name }}</option>
                    @endforeach
                </select>
                <svg viewBox="0 0 16 16" fill="currentColor" data-slot="icon" aria-hidden="true" class="pointer-events-none col-start-1 row-start-1 mr-2 size-5 self-center justify-self-end text-gray-400 sm:size-4">
                    <path d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
                </svg>
            </div>
        </div>

        <!-- Author -->
        <div class="sm:col-span-full">
            <label
                for="author"
                class="block text-sm/6 font-medium text-white"
            >Autor de la noticia</label>
            <div class="mt-2">
                <input
                    wire:model="author"
                    id="author"
                    type="text"
                    name="author"
                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"
                    placeholder="Escribe el autor de la noticia aquí..."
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
