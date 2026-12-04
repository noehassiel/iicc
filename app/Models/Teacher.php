<?php

namespace App\Models;

use App\Enums\TeachingMode;
use Database\Factories\TeacherFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * A teacher card on the Nosotros page: photo, name (Latin and Chinese), years teaching and class types.
 *
 * @property int $id
 * @property string $name
 * @property string|null $name_zh
 * @property string|null $photo_path
 * @property int|null $years_teaching
 * @property TeachingMode $teaching_mode
 * @property bool $is_published
 * @property int $position
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'name_zh', 'photo_path', 'years_teaching', 'teaching_mode', 'is_published', 'position'])]
class Teacher extends Model
{
    /** @use HasFactory<TeacherFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'teaching_mode' => TeachingMode::class,
            'years_teaching' => 'integer',
            'is_published' => 'boolean',
            'position' => 'integer',
        ];
    }

    /**
     * Published teachers in display order.
     *
     * @return Collection<int, self>
     */
    public static function published(): Collection
    {
        return self::query()->where('is_published', true)->orderBy('position')->orderBy('id')->get();
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? SiteImage::urlFor($this->photo_path) : null;
    }

    /**
     * Whether the photo was uploaded from the admin (and so can be deleted) rather than shipped with the site.
     */
    public function hasUploadedPhoto(): bool
    {
        return $this->photo_path !== null && ! str_starts_with($this->photo_path, 'img/');
    }

    public function deleteUploadedPhoto(): void
    {
        if ($this->hasUploadedPhoto()) {
            Storage::disk('public')->delete($this->photo_path);
        }
    }

    /**
     * "+11 años" / "1 año" in the current site language; null when the years are not set.
     */
    public function yearsLabel(): ?string
    {
        if ($this->years_teaching === null || $this->years_teaching < 1) {
            return null;
        }

        $label = $this->years_teaching === 1 ? __('1 año') : __('+:years años', ['years' => $this->years_teaching]);

        return is_string($label) ? $label : null;
    }
}
