@php
    $count = count($items);
    $isGallery = $config['mode'] === 'gallery';
    $max = $config['max'] ?? $count;
    $min = $config['min'] ?? $count;
    $recommended = $config['recommended'] ?? $count;
    $atMax = $isGallery && $count >= $max;
    $overRecommended = $isGallery && $count > $recommended;
@endphp

<section class="w-full max-w-5xl">
    <flux:button variant="ghost" size="sm" icon="arrow-left" :href="route('admin.site-images.index')" wire:navigate inset="left">Imágenes del sitio</flux:button>

    <div class="mt-2 flex flex-wrap items-center justify-between gap-4">
        <div>
            <flux:text size="sm">{{ $pageLabel }}</flux:text>
            <flux:heading size="xl" level="1">{{ $config['title'] }}</flux:heading>
        </div>
        <flux:button variant="ghost" size="sm" icon-trailing="arrow-top-right-on-square" :href="route($pageRoute)" target="_blank">Ver la página</flux:button>
    </div>

    <flux:callout icon="information-circle" class="mt-6">
        <flux:callout.heading>Dónde aparece</flux:callout.heading>
        <flux:callout.text>{{ $config['where'] }}</flux:callout.text>
    </flux:callout>

    <div class="mt-4 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
        <flux:heading>Antes de subir fotos</flux:heading>
        <ul class="mt-2 list-disc space-y-1 ps-5 text-sm text-zinc-600 dark:text-zinc-300">
            @if ($isGallery)
                <li>
                    <strong>Cantidad:</strong> {{ $count }} de máximo {{ $max }}.
                    Recomendamos {{ $recommended }} (así fue diseñada esta sección) y se necesitan al menos {{ $min }}.
                </li>
            @else
                <li><strong>Cantidad:</strong> {{ $count }} {{ $count === 1 ? 'lugar fijo' : 'lugares fijos' }}. Solo puedes cambiar la foto de cada lugar; no se agregan ni se quitan.</li>
            @endif
            <li><strong>Forma ideal:</strong> {{ $config['ratio'] }}. Si la foto es de otra proporción, el sitio la recorta para que encaje.</li>
            <li><strong>Archivo:</strong> JPG, PNG o WebP de hasta 8 MB. Se optimizan solas al subirlas.</li>
            @if ($config['captions'])
                <li><strong>Texto:</strong> escribe el texto en español y su traducción al chino. Si dejas el chino vacío, en chino se muestra el español.</li>
            @endif
        </ul>

        @if ($isGallery)
            <div class="mt-4">
                <div class="h-2 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $max }}" aria-valuenow="{{ $count }}" aria-label="Fotos usadas">
                    <div @class(['h-full rounded-full transition-all', 'bg-green-500' => ! $overRecommended, 'bg-amber-500' => $overRecommended && ! $atMax, 'bg-red-500' => $atMax]) style="width: {{ min(100, $count / max(1, $max) * 100) }}%"></div>
                </div>
                @if ($atMax)
                    <flux:text size="sm" class="mt-2 text-red-600 dark:text-red-400">Llegaste al máximo ({{ $max }}). Para agregar otra, primero quita una o cambia una existente.</flux:text>
                @elseif ($overRecommended)
                    <flux:text size="sm" class="mt-2 text-amber-600 dark:text-amber-400">Ya pasaste las {{ $recommended }} recomendadas. Puedes llegar hasta {{ $max }}, pero la sección se verá más cargada.</flux:text>
                @else
                    <flux:text size="sm" class="mt-2">Puedes agregar {{ $max - $count }} más; lo ideal son {{ $recommended }}.</flux:text>
                @endif
            </div>
        @endif
    </div>

    <form wire:submit="saveTexts" class="mt-8">
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($items as $index => $item)
                @php($image = $images[$item['id']] ?? null)
                @continue(! $image)
                <div wire:key="item-{{ $item['id'] }}" class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
                    <div class="flex items-center justify-between gap-2">
                        <flux:heading>{{ $isGallery ? 'Foto '.($index + 1) : ($config['slots'][$item['slot']] ?? 'Foto') }}</flux:heading>
                        @if ($isGallery)
                            <div class="flex items-center gap-1">
                                <flux:button type="button" size="xs" variant="ghost" icon="arrow-up" wire:click="move({{ $item['id'] }}, -1)" :disabled="$loop->first" aria-label="Mover antes" />
                                <flux:button type="button" size="xs" variant="ghost" icon="arrow-down" wire:click="move({{ $item['id'] }}, 1)" :disabled="$loop->last" aria-label="Mover después" />
                                <flux:button type="button" size="xs" variant="ghost" icon="trash" wire:click="delete({{ $item['id'] }})" wire:confirm="¿Quitar esta foto del sitio?" aria-label="Quitar foto" class="text-red-600!" />
                            </div>
                        @endif
                    </div>

                    <div class="relative">
                        <img src="{{ isset($replacements[$item['id']]) ? $replacements[$item['id']]->temporaryUrl() : $image->url() }}" alt="" loading="lazy" class="aspect-[4/3] w-full rounded-lg bg-zinc-100 object-contain dark:bg-zinc-700">
                        <div wire:loading.flex wire:target="replacements.{{ $item['id'] }}" class="absolute inset-0 items-center justify-center rounded-lg bg-white/70 text-sm font-medium dark:bg-zinc-900/70">Subiendo…</div>
                    </div>

                    <div>
                        <input type="file" id="replace-{{ $item['id'] }}" wire:model="replacements.{{ $item['id'] }}" accept="image/jpeg,image/png,image/webp" class="sr-only">
                        <flux:button type="button" size="sm" icon="arrow-up-tray" x-on:click="document.getElementById('replace-{{ $item['id'] }}').click()">Cambiar esta foto</flux:button>
                        @if ($image->canRestoreOriginal())
                            <flux:button type="button" size="sm" variant="ghost" icon="arrow-uturn-left" wire:click="restoreOriginal({{ $item['id'] }})" wire:confirm="¿Volver a la foto original? La foto que subiste se eliminará.">Restaurar foto original</flux:button>
                        @endif
                        <flux:error name="replacements.{{ $item['id'] }}" />
                    </div>

                    @if ($config['captions'])
                        <flux:input wire:model="items.{{ $index }}.caption_es" label="Texto de la foto (español)" maxlength="255" />
                        <flux:input wire:model="items.{{ $index }}.caption_zh" label="Texto de la foto (中文)" lang="zh-Hant" maxlength="255" />
                    @endif

                    @if ($config['online'] ?? false)
                        <flux:switch wire:model="items.{{ $index }}.is_online" label="Es una clase en línea" description="Muestra la etiqueta «En línea» sobre la foto." />
                    @endif
                </div>
            @endforeach

            @if ($isGallery && ! $atMax)
                <div class="flex flex-col items-center justify-center gap-3 rounded-xl border-2 border-dashed border-zinc-300 p-6 text-center dark:border-zinc-600">
                    <flux:icon name="photo" class="size-8 text-zinc-400" />
                    <flux:text>Agregar fotos<br>(puedes elegir varias; caben {{ $max - $count }} más)</flux:text>
                    <input type="file" id="add-photos" wire:model="newPhotos" accept="image/jpeg,image/png,image/webp" multiple class="sr-only">
                    <flux:button type="button" variant="primary" size="sm" icon="plus" x-on:click="document.getElementById('add-photos').click()">Elegir fotos</flux:button>
                    <div wire:loading wire:target="newPhotos" class="text-sm">Subiendo…</div>
                    <flux:error name="newPhotos.*" />
                </div>
            @endif
        </div>

        @if ($config['captions'] || ($config['online'] ?? false))
            <div class="sticky bottom-0 mt-6 flex items-center gap-4 border-t border-zinc-200 bg-white/90 py-4 backdrop-blur dark:border-zinc-700 dark:bg-zinc-900/90">
                <flux:button type="submit" variant="primary">Guardar textos</flux:button>
                <flux:text size="sm">Las fotos que subes, cambias, quitas o mueves se aplican al instante. Los textos se publican al pulsar «Guardar textos».</flux:text>
            </div>
        @else
            <flux:text size="sm" class="mt-6">Los cambios de foto se aplican al instante en el sitio.</flux:text>
        @endif
    </form>
</section>
