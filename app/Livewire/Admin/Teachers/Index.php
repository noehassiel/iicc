<?php

namespace App\Livewire\Admin\Teachers;

use App\Models\Teacher;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Maestros')]
class Index extends Component
{
    /**
     * @return Collection<int, Teacher>
     */
    #[Computed]
    public function teachers(): Collection
    {
        return Teacher::query()->orderBy('position')->orderBy('id')->get();
    }

    /**
     * Show or hide a teacher on the site.
     */
    public function togglePublished(Teacher $teacher): void
    {
        $teacher->update(['is_published' => ! $teacher->is_published]);
    }

    /**
     * Move a teacher one place earlier (-1) or later (1).
     */
    public function move(Teacher $teacher, int $direction): void
    {
        $ids = Teacher::query()->orderBy('position')->orderBy('id')->pluck('id')->map(intval(...))->values()->all();
        $index = array_flip($ids)[$teacher->id] ?? null;

        if ($index === null || ! isset($ids[$index + $direction])) {
            return;
        }

        [$ids[$index], $ids[$index + $direction]] = [$ids[$index + $direction], $ids[$index]];

        foreach ($ids as $position => $id) {
            Teacher::query()->whereKey($id)->update(['position' => $position]);
        }
    }

    public function delete(Teacher $teacher): void
    {
        $teacher->deleteUploadedPhoto();
        $teacher->delete();

        Flux::toast(variant: 'success', text: 'Maestro eliminado.');
    }

    public function render(): View
    {
        return view('livewire.admin.teachers.index');
    }
}
