<?php

namespace App\Http\Controllers;

use App\Models\WorkSchedule;
use App\Models\ScheduleAssignment;
use App\Models\Dokter;
use App\Models\Perawat;
use App\Models\Poli;
use Illuminate\Http\Request;

class WorkScheduleController extends Controller
{
    public function index()
    {
        $schedules = WorkSchedule::with('assignments.assignable')->get();
        return view('work-schedules.index', compact('schedules'));
    }

    public function master()
    {
        $schedules = WorkSchedule::withCount('assignments')->get();
        return view('master-data.jadwal', compact('schedules'));
    }

    public function create()
    {
        $overviewStats = \App\Support\PageStatistics::byStatus(WorkSchedule::query(), 'Total shift', ['active' => 'Aktif', 'inactive' => 'Nonaktif']);
        return view('work-schedules.create')->with('overviewStats', $overviewStats);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:work_schedules,code',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'color' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive'
        ]);

        WorkSchedule::create($validated);

        return redirect()->route('master-jadwal.index')->with('success', 'Work schedule created successfully');
    }

    public function edit(WorkSchedule $workSchedule)
    {
        return view('work-schedules.edit', compact('workSchedule'));
    }

    public function update(Request $request, WorkSchedule $workSchedule)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:work_schedules,code,' . $workSchedule->id,
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'color' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive'
        ]);

        $workSchedule->update($validated);

        return redirect()->route('master-jadwal.index')->with('success', 'Work schedule updated successfully');
    }

    public function destroy(WorkSchedule $workSchedule)
    {
        $workSchedule->delete();
        return redirect()->route('master-jadwal.index')->with('success', 'Work schedule deleted successfully');
    }

    public function assign(Request $request, WorkSchedule $workSchedule)
    {
        $dokters = Dokter::where('status', 'aktif')->get();
        $perawats = Perawat::where('status', 'aktif')->get();

        $polis = Poli::where('status', 'aktif')->orderBy('nama')->get(['id', 'nama']);
        $query = $workSchedule->assignments()->with(['assignable', 'poli']);

        if ($request->filled('search_staff')) {
            $searchStaff = $request->search_staff;
            $query->whereHasMorph('assignable', [Dokter::class, Perawat::class], function ($q, $type) use ($searchStaff) {
                $q->where(function ($sub) use ($searchStaff, $type) {
                    $sub->where('nama', 'like', "%{$searchStaff}%");
                    if ($type === Dokter::class) {
                        $sub->orWhere('spesialisasi', 'like', "%{$searchStaff}%");
                    }
                });
            });
        }

        if ($request->filled('search_day')) {
            $query->where('day_of_week', 'like', '%' . $request->search_day . '%');
        }

        if ($request->filled('search_poli')) {
            $query->whereRelation('poli', 'nama', 'like', '%' . $request->search_poli . '%');
        }

        $assignments = $query->paginate(10)->withQueryString();

        return view('work-schedules.assign', compact('workSchedule', 'dokters', 'perawats', 'polis', 'assignments'));
    }

    public function storeAssignment(Request $request, WorkSchedule $workSchedule)
    {
        $validated = $request->validate([
            'staff_type' => 'required|in:dokter,perawat',
            'staff_id' => 'required|integer',
            'days' => 'required|array|min:1',
            'days.*' => 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'poli_id' => 'nullable|integer|exists:polis,id,status,aktif',
            'status' => 'required|in:active,inactive'
        ]);

        $assignableType = $validated['staff_type'] === 'dokter' ? Dokter::class : Perawat::class;

        foreach ($validated['days'] as $day) {
            ScheduleAssignment::updateOrCreate(
                [
                    'work_schedule_id' => $workSchedule->id,
                    'assignable_type' => $assignableType,
                    'assignable_id' => $validated['staff_id'],
                    'day_of_week' => $day
                ],
                [
                    'poli_id' => $validated['poli_id'] ?? null,
                    'status' => $validated['status']
                ]
            );
        }

        return redirect()->route('work-schedules.assign', $workSchedule)->with('success', 'Assignment created successfully');
    }

    public function destroyAssignment(ScheduleAssignment $assignment)
    {
        $scheduleId = $assignment->work_schedule_id;
        $assignment->delete();
        
        return redirect()->route('work-schedules.assign', $scheduleId)->with('success', 'Assignment deleted successfully');
    }
}
