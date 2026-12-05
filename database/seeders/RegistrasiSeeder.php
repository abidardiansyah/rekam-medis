<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Registrasi;
use App\Models\ScheduleAssignment;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegistrasiSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Pasien::where('status', 'aktif')->orderBy('id')->pluck('id');
        $assignments = ScheduleAssignment::with('workSchedule')
            ->where('assignable_type', Dokter::class)->where('status', 'active')
            ->whereHasMorph('assignable', [Dokter::class], fn ($q) => $q->where('status', 'aktif'))
            ->whereHas('poli', fn ($q) => $q->where('status', 'aktif')->whereNotNull('kode_antrean'))
            ->whereHas('workSchedule', fn ($q) => $q->where('status', 'active'))
            ->orderBy('id')->get()->groupBy('day_of_week');
        if ($patients->isEmpty()) {
            return;
        }

        $today = CarbonImmutable::today('Asia/Jakarta');
        $reasons = ['Pemeriksaan gigi rutin', 'Kontrol perawatan gigi', 'Gigi terasa ngilu'];
        DB::transaction(function () use ($today, $patients, $assignments, $reasons) {
            $patientIndex = 0;
            for ($day = 0; $day < 3; $day++) {
                $date = $today->addDays($day);
                $daily = Registrasi::whereDate('tanggal_kunjungan', $date);
                $prefix = 'REG-' . $date->format('Ymd') . '-';
                $sequence = (int) substr((string) (clone $daily)->where('no_registrasi', 'like', $prefix.'%')->max('no_registrasi'), -4);
                $roster = $assignments->get($date->locale('id')->dayName, collect());
                foreach ($roster->sortBy('workSchedule.start_time')->groupBy('work_schedule_id') as $team) {
                    $shift = $team->first()->workSchedule;
                    $start = $date->setTimeFromTimeString($shift->start_time);
                    $limit = $date->setTimeFromTimeString($shift->end_time);
                    if ($limit <= $start) {
                        $limit = $limit->addDay();
                    }
                    foreach ([7, 34, 66, 97, 132, 169] as $index => $offset) {
                        $assignment = $team[$index % $team->count()];
                        $from = $start->addMinutes($offset);
                        $to = $from->addMinutes([21, 25, 23][$index % 3]);
                        $patient = $patients[$patientIndex++ % $patients->count()];
                        if ($to > $limit || !$to->isSameDay($date)) {
                            continue;
                        }
                        $busy = (clone $daily)->where('status', '!=', 'batal')
                            ->where(fn ($q) => $q->where('dokter_id', $assignment->assignable_id)->orWhere('pasien_id', $patient))
                            ->whereTime('jam_mulai', '<', $to->format('H:i:s'))
                            ->whereTime('jam_selesai', '>', $from->format('H:i:s'))->exists();
                        if ($busy) {
                            continue;
                        }
                        Registrasi::create(Poli::nextTicket($assignment->poli_id, $date->toDateString()) + [
                            'no_registrasi' => sprintf('%s%04d', $prefix, ++$sequence),
                            'pasien_id' => $patient,
                            'dokter_id' => $assignment->assignable_id,
                            'work_schedule_id' => $shift->id,
                            'schedule_assignment_id' => $assignment->id,
                            'tanggal_kunjungan' => $date->toDateString(),
                            'jam_kunjungan' => $from->format('H:i'),
                            'jam_mulai' => $from->format('H:i'),
                            'jam_selesai' => $to->format('H:i'),
                            'keluhan' => $reasons[$index % 3],
                            'jenis_kunjungan' => $index % 3 === 1 ? 'kontrol' : 'baru',
                            'status' => 'menunggu',
                        ]);
                    }
                }
            }
        });
    }
}
