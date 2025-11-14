<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Photo;

class PhotoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Photo::create([
            'title' => 'Закат на море',
            'description' => 'Красивый закат над океаном с яркими оранжевыми и розовыми оттенками.',
            'filename' => 'sunset_ocean.jpg'
        ]);

        Photo::create([
            'title' => 'Поход в горы',
            'description' => 'Группа друзей во время восхождения на горную вершину в Альпах.',
            'filename' => 'mountain_hike.jpg'
        ]);

        Photo::create([
            'title' => 'Городской пейзаж',
            'description' => 'Современный мегаполис с небоскребами и оживленными улицами.',
            'filename' => 'cityscape.jpg'
        ]);

        Photo::create([
            'title' => 'Цветущий сад',
            'description' => 'Весенний сад с разнообразными цветами и зеленью.',
            'filename' => 'garden_flowers.jpg'
        ]);

        Photo::create([
            'title' => 'Лесная тропинка',
            'description' => 'Узкая тропинка в густом лесу, освещенная солнцем.',
            'filename' => 'forest_path.jpg'
        ]);
    }
}
