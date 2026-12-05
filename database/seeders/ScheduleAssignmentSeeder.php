<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ScheduleAssignment;
use App\Models\WorkSchedule;
use App\Models\Dokter;
use App\Models\Perawat;
use App\Models\Poli;
use Illuminate\Support\Facades\DB;

class ScheduleAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $polis = Poli::where('status', 'aktif')->whereNotNull('kode_antrean')
            ->orderBy('kode')->orderBy('id')->pluck('id');

        DB::transaction(function () use ($polis) {
            if (!ScheduleAssignment::exists()) {
                $this->seedAssignments($polis);
                return;
            }

            if ($polis->isEmpty()) {
                return;
            }

            // Older demo assignments stored one of these room labels instead of a poli.
            $assignments = ScheduleAssignment::where('assignable_type', Dokter::class)
                ->whereNull('poli_id')
                ->whereIn('room', ['Ruang 101', 'Ruang 102', 'Ruang 103', 'Ruang 201', 'Ruang 202'])
                ->orderBy('day_of_week')->orderBy('work_schedule_id')->orderBy('id')->get();

            foreach ($assignments->groupBy('day_of_week') as $dailyAssignments) {
                foreach ($dailyAssignments->values() as $index => $assignment) {
                    $assignment->update(['poli_id' => $polis[$index % $polis->count()]]);
                }
            }
        });
    }

    private function seedAssignments(\Illuminate\Support\Collection $polis): void
    {
        $schedules = WorkSchedule::all();
        $dokters = Dokter::where('status', 'aktif')->get();
        $perawats = Perawat::where('status', 'aktif')->get();
        
        if ($schedules->isEmpty() || $dokters->isEmpty() || $polis->isEmpty()) {
            return;
        }

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $rooms = ['Ruang 101', 'Ruang 102', 'Ruang 103', 'Ruang 201', 'Ruang 202'];

        // Assign dokter ke shifts
        foreach ($schedules as $schedule) {
            // Assign 3-4 dokter per shift
            $assignedDokters = $dokters->random(min(4, $dokters->count()));
            
            foreach ($assignedDokters->values() as $index => $dokter) {
                // Random 3-5 hari per dokter
                $assignedDays = collect($days)->random(rand(3, 5));
                
                foreach ($assignedDays as $day) {
                    ScheduleAssignment::create([
                        'work_schedule_id' => $schedule->id,
                        'assignable_type' => Dokter::class,
                        'assignable_id' => $dokter->id,
                        'day_of_week' => $day,
                        'poli_id' => $polis[$index % $polis->count()],
                        'status' => 'active'
                    ]);
                }
            }
        }

        // Assign perawat ke shifts
        if ($perawats->isNotEmpty()) {
            foreach ($schedules as $schedule) {
                $assignedPerawats = $perawats->random(min(3, $perawats->count()));
                
                foreach ($assignedPerawats as $perawat) {
                    $assignedDays = collect($days)->random(rand(4, 6));
                    
                    foreach ($assignedDays as $day) {
                        ScheduleAssignment::create([
                            'work_schedule_id' => $schedule->id,
                            'assignable_type' => Perawat::class,
                            'assignable_id' => $perawat->id,
                            'day_of_week' => $day,
                            'room' => $rooms[array_rand($rooms)],
                            'status' => 'active'
                        ]);
                    }
                }
            }
        }
    }
}
