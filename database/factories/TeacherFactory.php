<?php

namespace Database\Factories;

use App\Enums\TeachingMode;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'name_zh' => '王小明',
            'photo_path' => null,
            'years_teaching' => fake()->numberBetween(1, 20),
            'teaching_mode' => TeachingMode::Both,
            'is_published' => true,
            'position' => 0,
        ];
    }

    /**
     * Indicate that the teacher is hidden from the site.
     */
    public function hidden(): static
    {
        return $this->state(fn (array $attributes) => ['is_published' => false]);
    }
}
