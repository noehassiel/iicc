<section class="w-full max-w-5xl">
    <flux:heading size="xl" level="1">Imágenes del sitio</flux:heading>
    <flux:text class="mt-2 max-w-2xl">
        Aquí cambias las fotos de cada página y los textos que las acompañan, en español y en chino. Elige una página, abre una sección y listo.
        Cada sección te indica cuántas fotos admite para que el diseño del sitio no se desacomode.
    </flux:text>
    <flux:text class="mt-1 max-w-2xl">Los banners de la página de inicio, los eventos y las reseñas tienen su propio apartado en el menú.</flux:text>

    <div class="mt-8 space-y-12">
        @foreach ($this->pages as $page)
            <div wire:key="page-{{ $page['key'] }}">
                <div class="flex items-center justify-between gap-4 border-b border-zinc-200 pb-2 dark:border-zinc-700">
                    <flux:heading size="lg" level="2">{{ $page['label'] }}</flux:heading>
                    <flux:button variant="ghost" size="sm" icon-trailing="arrow-top-right-on-square" :href="route($page['route'])" target="_blank">Ver página</flux:button>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($page['sections'] as $section)
                        <a href="{{ route('admin.site-images.edit', $section['key']) }}" wire:navigate wire:key="section-{{ $section['key'] }}"
                            class="group flex flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white transition hover:border-zinc-400 dark:border-zinc-700 dark:bg-zinc-800 dark:hover:border-zinc-500">
                            @if ($section['cover'])
                                <img src="{{ $section['cover'] }}" alt="" loading="lazy" class="aspect-[16/7] w-full bg-zinc-100 object-cover dark:bg-zinc-700">
                            @endif
                            <div class="flex flex-1 flex-col gap-2 p-4">
                                <span class="font-medium text-zinc-800 dark:text-white">{{ $section['title'] }}</span>
                                <span class="line-clamp-3 text-sm text-zinc-500">{{ $section['where'] }}</span>
                                <div class="mt-auto flex flex-wrap items-center gap-2 pt-2">
                                    @if ($section['mode'] === 'gallery')
                                        <flux:badge size="sm">{{ $section['total'] }} fotos · máximo {{ $section['max'] }}</flux:badge>
                                    @else
                                        <flux:badge size="sm">{{ $section['total'] }} {{ $section['total'] === 1 ? 'foto' : 'fotos' }} (solo se reemplazan)</flux:badge>
                                    @endif
                                    @if ($section['edited'])
                                        <flux:badge size="sm" color="green">Editada</flux:badge>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
