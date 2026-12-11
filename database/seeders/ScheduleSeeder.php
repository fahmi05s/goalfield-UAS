<?php

namespace Database\Seeders;

use App\Models\Field;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Define field prices
        $prices = [
            'Lapangan A' => 100000,
            'Lapangan B' => 150000,
            'Lapangan C' => 200000,
        ];
        // 2. Get fields
        $fields = Field::whereIn('name', array_keys($prices))
            ->where('status', 'active')
            ->get();
        $today = Carbon::today();

        // 3. Loop through fields
        foreach ($fields as $field) {
            // 4. Loop through dates
            for ($day = 0; $day < 3; $day++) {
                $date = $today->copy()->addDays($day)->format('Y-m-d');
                // 5. Loop through time slots
                for ($hour = 8; $hour < 22; $hour++) {
                    $startTime = sprintf('%02d:00:00', $hour);
                    $endTime = sprintf('%02d:00:00', $hour + 1);
                    // 6. Create schedule
                    Schedule::firstOrCreate(
                        [
                            'field_id' => $field->id,
                            'date' => $date,
                            'start_time' => $startTime,
                        ],
                        [
                            'end_time' => $endTime,
                            'price' => $prices[$field->name],
                            'stock' => 1,
                        ]
                    );
                }
            }
        }
    }
}
