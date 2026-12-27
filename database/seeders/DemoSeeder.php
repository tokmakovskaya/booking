<?php

namespace Database\Seeders;

use App\Models\Booking\Business;
use App\Models\News;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $examples = [
            ['Студия «Линия»', 'Учебная улица, 1', 'Студия стрижек и укладок',
                [['Стрижка', 45, 1500], ['Укладка', 30, 1000]],
                [['Анна', 'Стилист', [0, 1]], ['Мария', 'Мастер по укладкам', [1]]]],
            ['Мастерская «Кадр»', 'Учебная улица, 2', 'Портретная фотостудия',
                [['Деловой портрет', 30, 2200], ['Семейная фотосессия', 60, 4000]],
                [['Илья', 'Фотограф', [0, 1]]]],
        ];

        foreach ($examples as $index => [$name, $address, $description, $services, $people]) {
            $business = Business::firstOrCreate(compact('name', 'address'), [
                'description' => $description, 'phone' => '+7 000 000-00-0'.($index + 1), 'timezone' => 'Europe/Moscow',
            ]);
            $ids = [];
            foreach ($services as [$label, $duration, $price]) {
                $ids[] = $business->services()->firstOrCreate(['name' => $label], [
                    'duration_minutes' => $duration, 'price' => $price,
                ])->id;
            }
            foreach ($people as [$person, $position, $choices]) {
                $specialist = $business->specialists()->firstOrCreate(['name' => $person], ['position' => $position]);
                $specialist->services()->syncWithoutDetaching(array_map(fn ($i) => $ids[$i], $choices));
                for ($i = 1; $i <= 7; $i++) {
                    $day = now($business->timezone)->startOfDay()->addDays($i);
                    $start = $day->copy()->setTime(10, 0)->utc();
                    $end = $day->copy()->setTime(14, 0)->utc();
                    if (! $specialist->workIntervals()->where('starts_at', '<', $end)->where('ends_at', '>', $start)->exists()) {
                        $specialist->workIntervals()->create(['starts_at' => $start, 'ends_at' => $end]);
                    }
                }
            }
        }

        if (! News::withTrashed()->exists()) {
            foreach ([
                ['Запись на неделю', 'Выберите удобный день для визита.', 'В каталоге выберите предприятие, услугу и специалиста. Свободные интервалы показаны в местном времени.'],
                ['Как отменить визит', 'Планы изменились? Откройте личный кабинет.', 'До начала визита кнопку отмены можно найти в разделе «Мои записи». После отмены время снова доступно.'],
                ['Как узнать статус', 'Проверяйте подтверждение в кабинете.', 'Сразу после оформления статус записи — «На рассмотрении». Администратор проверит заявку и подтвердит визит.'],
            ] as $i => [$title, $preview, $content]) {
                News::create(compact('title', 'preview', 'content') + ['published_at' => now()->subDays($i), 'is_active' => true]);
            }
        }
    }
}
