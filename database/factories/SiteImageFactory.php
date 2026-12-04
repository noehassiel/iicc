<?php

namespace Database\Factories;

use App\Models\SiteImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteImage>
 */
class SiteImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'section' => 'cursos.ninos',
            'slot' => null,
            'path' => 'site-images/'.fake()->uuid().'.webp',
            'position' => 0,
        ];
    }
}
