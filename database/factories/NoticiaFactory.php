<?php

namespace Database\Factories;

use App\Models\Noticia;
use Illuminate\Database\Eloquent\Factories\Factory;


class NoticiaFactory extends Factory
{
    protected $model = Noticia::class;

    public function definition()
    {
        return [
            'titulo' => $this->faker->sentence,
            'subtitulo' => $this->faker->sentence(6),
            'texto' => $this->faker->paragraph(5),
            'imagem' => null, // ou pode gerar algo tipo 'img1.jpg'
            'autor' => $this->faker->name,
            'data_publicacao' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}