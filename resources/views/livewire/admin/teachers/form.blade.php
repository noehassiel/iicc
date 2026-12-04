<section class="w-full max-w-2xl">
    <flux:button variant="ghost" size="sm" icon="arrow-left" :href="route('admin.teachers.index')" wire:navigate inset="left">Maestros</flux:button>

    <flux:heading size="xl" level="1" class="mt-2">{{ $teacher ? 'Editar maestro' : 'Nuevo maestro' }}</flux:heading>
    <flux:text class="mt-2">Estos datos se ven en la tarjeta del maestro en la página «Nosotros»: la foto, el nombre y, debajo, los años de enseñanza y el tipo de clases.</flux:text>

    <form wire:submit="save" class="mt-8 space-y-6">
        <div>
            <flux:label>Foto</flux:label>
            <flux:text size="sm" class="mt-1">Cuadrada, con el rostro centrado y fondo claro. JPG, PNG o WebP de hasta 8 MB. Se muestra en un recuadro cuadrado.</flux:text>
            <div class="mt-3 flex items-center gap-4">
                @if ($photo)
                    <img src="{{ $photo->temporaryUrl() }}" alt="" class="size-28 rounded-xl bg-zinc-100 object-cover object-top">
                @elseif ($teacher?->photoUrl())
                    <img src="{{ $teacher->photoUrl() }}" alt="" class="size-28 rounded-xl bg-zinc-100 object-cover object-top">
                @else
                    <div class="grid size-28 place-items-center rounded-xl bg-zinc-100 text-zinc-400 dark:bg-zinc-700"><flux:icon name="user" class="size-8" /></div>
                @endif
                <div>
                    <input type="file" id="teacher-photo" wire:model="photo" accept="image/jpeg,image/png,image/webp" class="sr-only">
                    <flux:button type="button" size="sm" icon="arrow-up-tray" x-on:click="document.getElementById('teacher-photo').click()">{{ $teacher?->photo_path ? 'Cambiar foto' : 'Elegir foto' }}</flux:button>
                    <div wire:loading wire:target="photo" class="mt-2 text-sm">Subiendo…</div>
                </div>
            </div>
            <flux:error name="photo" />
        </div>

        <flux:input wire:model="name" label="Nombre" description="Como debe verse en español, por ejemplo: Nora Wang." required />

        <flux:input wire:model="name_zh" label="Nombre en chino (中文)" lang="zh-Hant" description="Opcional. Se muestra debajo del nombre, en caracteres tradicionales." />

        <flux:input wire:model="years_teaching" type="number" min="1" max="60" label="Años de enseñanza" description="Opcional. Si lo dejas vacío no se muestra. Ejemplo: 11 se muestra como «+11 años»." />

        <flux:select wire:model="teaching_mode" label="Tipo de clases">
            @foreach (App\Enums\TeachingMode::cases() as $mode)
                <flux:select.option :value="$mode->value">{{ $mode->adminLabel() }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:switch wire:model="is_published" label="Mostrar en el sitio" description="Apágalo para ocultar al maestro sin borrarlo." />

        <flux:button type="submit" variant="primary">Guardar</flux:button>
    </form>
</section>
