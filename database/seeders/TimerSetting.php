<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Models\TimerSetting as TimerSettingModel;

class TimerSetting extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TimerSettingModel::create([
            "timer_id" => 2,
            "entity_id" => 2
        ]);
    }
}
