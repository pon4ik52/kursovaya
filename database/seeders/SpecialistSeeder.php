<?php

namespace Database\Seeders;

use App\Models\Specialist;
use Illuminate\Database\Seeder;

class SpecialistSeeder extends Seeder
{
    public function run(): void
    {
        $specialists = [
            ['Кристина', 'грумер эксперт', 'г. Нижневартовск', 'assets/images/specialist-kristina.png', 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=864267'],
            ['Максим', 'топ грумер', 'г. Нижневартовск', 'assets/images/specialist-maksim.png', 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=1037529'],
            ['Катя', 'старший грумер', 'г. Нижневартовск', 'assets/images/specialist-katya.png', 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=2833980'],
            ['Елена', 'старший грумер', 'г. Нижневартовск', 'assets/images/specialist-elena.png', 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=3697642'],
            ['Мария', 'младший грумер', 'г. Нижневартовск', 'assets/images/specialist-maria.png', 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=4455698'],
            ['Лиана', 'младший грумер', 'г. Нижневартовск', 'assets/images/specialist-liana.png', 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=4507587'],
            ['Дина', 'грумер', 'г. Тюмень', 'assets/images/specialist-dina.png', 'https://dikidi.net/ru/profile/1699980/master/4007005'],
            ['Екатерина', 'младший грумер', 'г. Тюмень', 'assets/images/specialist-ekaterina.png', 'https://dikidi.net/profile/staya_1699980/'],
        ];

        foreach ($specialists as $index => [$name, $title, $city, $photoPath, $bookingUrl]) {
            Specialist::firstOrCreate(
                ['name' => $name],
                [
                    'title' => $title,
                    'city' => $city,
                    'photo_path' => $photoPath,
                    'booking_url' => $bookingUrl,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }
    }
}
