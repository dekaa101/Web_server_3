<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        // Пары картинок из public/images: превью + полное изображение
        $images = [
            ['preview.jpg', 'full.jpeg'],
            ['preview_2.jpg', 'full_2.jpeg'],
        ];
        [$preview, $full] = $this->faker->randomElement($images);

        return [
            'date'          => $this->faker->dateTimeBetween('-1 year', 'now'),
            'name'          => rtrim($this->faker->realText(50), '.'),
            'short_desc'    => $this->faker->realText(100),
            'desc'          => $this->faker->realText(800),
            'preview_image' => $preview,
            'full_image'    => $full,
        ];
    }
}
