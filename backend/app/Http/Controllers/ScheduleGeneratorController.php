<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Stall;
use App\Models\StallShift;
use App\Models\User;
use App\Models\Employees;
use Carbon\Carbon;
use Exception;
use DB;

class ScheduleGeneratorController extends Controller
{
    private function getWeekRange(int $year, int $weekNumber)
    {
        $startOfYear = Carbon::createFromDate($year, 1, 1);
        $startDate = $startOfYear->setISODate($year, $weekNumber, Carbon::MONDAY);
        $endDate = $startDate->clone()->addDays(6);
        return [
            'start_date' => $startDate->toDateString(), 
            'end_date' => $endDate->toDateString()
        ];
    }
    public function check(Request $request)
    {
        try {
            $request->validate([
                'stall_id'      => 'required|exists:stalls,id',
                'year'          => 'required|integer|min:2020',
                'week_number'   => 'required|integer|min:1|max:53',
            ]);
            
            $period = $this->getWeekRange($request->year, $request->week_number);
            $exists = Schedule::where('stall_id', $request->stall_id)
                            ->whereBetween('date', [$period['start_date'], $period['end_date']])
                            ->where('is_published', true) 
                            ->exists();
                            
            return response()->json([
                'exists'      => $exists, 
                'period'      => $period,
                'message'     => $exists ? 'Jadwal sudah terbit untuk periode ini.' : 'Jadwal belum dibuat untuk periode ini.',
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => 'Validasi Gagal.', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error Fatal Server Internal (500)', 
                'error_detail' => $e->getMessage()
            ], 500);
        }
    }
    public function generate(Request $request)
    {
        try {
            $request->validate([
                'stall_id'      => 'required|exists:stalls,id',
                'year'          => 'required|integer|min:2020',
                'week_number'   => 'required|integer|min:1|max:53',
            ]);

            $period = $this->getWeekRange($request->year, $request->week_number);
            $startDate = Carbon::parse($period['start_date']);
            $endDate = $period['end_date'];
            $shiftsNeeded = StallShift::where('stall_id', $request->stall_id)->get();
            $availableEmployees = Employees::whereHas('stalls', function($query) use ($request) {
                $query->where('stall_id', $request->stall_id);
            })->get();

            if ($availableEmployees->isEmpty() || $shiftsNeeded->isEmpty()) {
                 return response()->json(['message' => 'Tidak ada karyawan atau shift yang terdaftar untuk kedai ini.'], 404);
            }
            DB::beginTransaction(); 

            $currentDate = $startDate->clone();
            
            while ($currentDate->lte($endDate)) {
                $employeePool = $availableEmployees->pluck('id')->shuffle(); 
                $usedEmployeesToday = collect(); 

                foreach ($shiftsNeeded as $stallShift) {
                    $shiftId = $stallShift->shift_id;
                    $workersNeeded = $stallShift->number_of_workers;
                    $availableForShift = $employeePool->diff($usedEmployeesToday);

                    if ($availableForShift->count() >= $workersNeeded) {
                        $selectedWorkers = $availableForShift->take($workersNeeded);
                        $schedule = Schedule::create([
                            'stall_id' => $request->stall_id,
                            'shift_id' => $shiftId,
                            'date' => $currentDate->toDateString(),
                            'is_published' => true, 
                        ]);
                        $schedule->employees()->attach($selectedWorkers->toArray(), []); 
                        $usedEmployeesToday = $usedEmployeesToday->merge($selectedWorkers);
                    }
                }
                
                $currentDate->addDay();
            }

            DB::commit(); 
            
            return response()->json([
                'exists' => true,
                'message' => "Jadwal untuk Minggu {$request->week_number} Tahun {$request->year} berhasil dibuat.",
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => 'Validasi Gagal.', 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Gagal membuat jadwal karena Error Fatal: ' . $e->getMessage(),
                'error_type' => get_class($e)
            ], 500);
        }
    }
public function show(Request $request)
{
    try {
        $period = $this->getWeekRange($request->year, $request->week_number);
        $schedules = Schedule::with([
            'employees.user',
            'shift'
        ])
        ->where('stall_id', $request->stall_id)
        ->whereBetween('date', [$period['start_date'], $period['end_date']])
        ->where('is_published', true)
        ->get();
        
        if ($schedules->isEmpty()) {
             return response()->json(['status' => 'success', 'data' => []], 200);
        }
        $groupedByDate = $schedules->groupBy('date');
        $formattedSchedule = [];

        foreach ($groupedByDate as $date => $dailySchedules) {
            
            $slots = [];
            $groupedByShift = $dailySchedules->groupBy('shift_id');

            foreach ($groupedByShift as $shiftId => $shiftSchedules) {
                
                $users = [];
                $shiftDetail = $shiftSchedules->first()->shift;
                $startTime = substr($shiftDetail->start_time, 0, -3);
                $endtime = substr($shiftDetail->finish_time,0,-3);
                $plisTime = substr($shiftDetail->end_time, 0, -3);
                
                foreach ($shiftSchedules as $scheduleEntry) {
                    
                    foreach ($scheduleEntry->employees as $employee) {
                        
                        $users[] = [
                            'name' => $employee->user->name, 
                            'role' => $employee->user->role_name, 
                        ];
                    }
                }

$slots[] = [
    // 🛑 PERBAIKAN WAKTU: Menghilangkan detik (misal: 07:00 - 12:00)
    'time' => $startTime. ' - '. $endtime,
    'users' => $users
];


            }
            
            $formattedSchedule[] = [
                'date' => $date,
                'slots' => $slots
            ];
        }

        // 3. KIRIM RESPON KE VUE
        return response()->json([
            'status' => 'success',
            'data' => $formattedSchedule
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['message' => 'Validasi Gagal.', 'errors' => $e->errors()], 422);
    } catch (Exception $e) {
        return response()->json([
            'message' => 'Gagal mengambil jadwal: ' . $e->getMessage(),
            'error_detail' => $e->getTraceAsString()
        ], 500);
    }
}
}