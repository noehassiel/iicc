<section class="w-full max-w-4xl">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <flux:heading size="xl" level="1">Maestros</flux:heading>
        <flux:button variant="primary" icon="plus" :href="route('admin.teachers.create')" wire:navigate>Nuevo maestro</flux:button>
    </div>

    <flux:text class="mt-2">
        Los maestros aparecen en la página «Nosotros», en este mismo orden. Usa las flechas para cambiar su lugar y el interruptor para mostrarlos u ocultarlos sin borrarlos.
    </flux:text>

    <flux:table class="mt-6">
        <flux:table.columns>
            <flux:table.column>Maestro</flux:table.column>
            <flux:table.column class="max-sm:hidden">Años</flux:table.column>
            <flux:table.column class="max-sm:hidden">Clases</flux:table.column>
            <flux:table.column>Orden</flux:table.column>
            <flux:table.column>Publicado</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($this->teachers as $teacher)
                <flux:table.row :key="$teacher->id">
                    <flux:table.cell>
                        <a href="{{ route('admin.teachers.edit', $teacher) }}" wire:navigate class="flex items-center gap-3">
                            @if ($teacher->photoUrl())
                                <img src="{{ $teacher->photoUrl() }}" alt="" class="size-10 shrink-0 rounded-full object-cover object-top">
                            @else
                                <div class="size-10 shrink-0 rounded-full bg-zinc-100 dark:bg-zinc-700"></div>
                            @endif
                            <span>
                                <span class="block font-medium text-zinc-800 dark:text-white">{{ $teacher->name }}</span>
                                @if ($teacher->name_zh)
                                    <span class="block text-sm text-zinc-500" lang="zh-Hant">{{ $teacher->name_zh }}</span>
                                @endif
                            </span>
                        </a>
                    </flux:table.cell>
                    <flux:table.cell class="max-sm:hidden">{{ $teacher->years_teaching ?? '—' }}</flux:table.cell>
                    <flux:table.cell class="max-sm:hidden"><flux:badge size="sm">{{ $teacher->teaching_mode->adminLabel() }}</flux:badge></flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-1">
                            <flux:button size="xs" variant="ghost" icon="arrow-up" wire:click="move({{ $teacher->id }}, -1)" :disabled="$loop->first" aria-label="Mover antes" />
                            <flux:button size="xs" variant="ghost" icon="arrow-down" wire:click="move({{ $teacher->id }}, 1)" :disabled="$loop->last" aria-label="Mover después" />
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:switch :checked="$teacher->is_published" wire:click="togglePublished({{ $teacher->id }})" aria-label="Publicado" />
                    </flux:table.cell>
                    <flux:table.cell align="end">
                        <flux:dropdown align="end">
                            <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" inset="top bottom" aria-label="Acciones" />
                            <flux:menu>
                                <flux:menu.item icon="pencil-square" :href="route('admin.teachers.edit', $teacher)" wire:navigate>Editar</flux:menu.item>
                                <flux:menu.item icon="trash" variant="danger" wire:click="delete({{ $teacher->id }})" wire:confirm="¿Eliminar a {{ $teacher->name }}? Esta acción no se puede deshacer.">Eliminar</flux:menu.item>
                            </flux:menu>
                        </flux:dropdown>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6" class="text-center">Aún no hay maestros.</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</section>
