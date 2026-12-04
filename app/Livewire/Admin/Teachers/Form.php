<?php

namespace App\Livewire\Admin\Teachers;

use App\Enums\TeachingMode;
use App\Models\Teacher;
use App\Support\SiteImageUploader;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;

    public ?Teacher $teacher = null;

    public string $name = '';

    public string $name_zh = '';

    public ?int $years_teaching = null;

    public string $teaching_mode = 'both';

    public bool $is_published = true;

    /** @var UploadedFile|null */
    public $photo = null;

    /**
     * Load the teacher being edited, or start a blank one.
     */
    public function mount(?Teacher $teacher = null): void
    {
        if ($teacher?->exists) {
            $this->teacher = $teacher;
            $this->fill([
                'name' => $teacher->name,
                'name_zh' => (string) $teacher->name_zh,
                'years_teaching' => $teacher->years_teaching,
                'teaching_mode' => $teacher->teaching_mode->value,
                'is_published' => $teacher->is_published,
            ]);
        }
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_zh' => ['nullable', 'string', 'max:255'],
            'years_teaching' => ['nullable', 'integer', 'between:1,60'],
            'teaching_mode' => ['required', Rule::enum(TeachingMode::class)],
            'is_published' => ['boolean'],
            'photo' => [$this->teacher?->photo_path ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        unset($validated['photo']);
        $validated['name_zh'] = trim($validated['name_zh'] ?? '') ?: null;

        $teacher = $this->teacher ?? new Teacher(['position' => (int) Teacher::query()->max('position') + 1]);
        $teacher->fill($validated);

        if ($this->photo) {
            $teacher->deleteUploadedPhoto();
            $teacher->photo_path = SiteImageUploader::store($this->photo);
        }

        $teacher->save();

        Flux::toast(variant: 'success', text: 'Maestro guardado.');

        $this->redirectRoute('admin.teachers.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.admin.teachers.form')
            ->title($this->teacher ? 'Editar maestro' : 'Nuevo maestro');
    }
}
