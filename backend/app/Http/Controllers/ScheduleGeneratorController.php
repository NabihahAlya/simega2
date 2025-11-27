<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\StallShift;
use App\Models\Employees; 
use App\Models\User;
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
            $isPublished = Schedule::where('stall_id', $request->stall_id)
                ->whereBetween('date', [$period['start_date'], $period['end_date']])
                ->where('is_published', true) 
                ->exists();          
            $isDraft = Schedule::where('stall_id', $request->stall_id)
                ->whereBetween('date', [$period['start_date'], $period['end_date']])
                ->where('is_published', false) 
                ->exists();       
            $exists = $isPublished || $isDraft;
            $message = 'Jadwal belum dibuat untuk periode ini.';
            if ($isPublished) {
                $message = 'Jadwal sudah terbit untuk periode ini.';
            } elseif ($isDraft) {
                $message = 'Draft jadwal sudah ada dan siap diedit/terbitkan.';
            }            
            return response()->json([
                'exists'      => $exists, 
                'is_published'=> $isPublished, 
                'is_draft'    => $isDraft,     
                'period'      => $period,
                'message'     => $message,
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
            $isPublished = Schedule::where('stall_id', $request->stall_id)
                ->whereBetween('date', [$period['start_date'], $period['end_date']])
                ->where('is_published', true) 
                ->exists();               
            if ($isPublished) {
                return response()->json(['message' => 'Tidak dapat membuat/mengubah draft. Jadwal untuk periode ini sudah diterbitkan.'], 403);
            }
            $shiftsNeeded = StallShift::where('stall_id', $request->stall_id)->get();
            $availableEmployees = Employees::whereHas('stalls', function($query) use ($request) {
                $query->where('stall_id', $request->stall_id);
            })->get(); 
            return response()->json($availableEmployees);
            if ($availableEmployees->isEmpty() || $shiftsNeeded->isEmpty()) {
                return response()->json(['message' => 'Tidak ada karyawan atau shift yang terdaftar untuk kedai ini.'], 404);
            }      
            DB::beginTransaction();
            $scheduleIdsToDelete = Schedule::where('stall_id', $request->stall_id)
                ->whereBetween('date', [$period['start_date'], $period['end_date']])
                ->where('is_published', false)
                ->pluck('id'); 
            if ($scheduleIdsToDelete->isNotEmpty()) {
                DB::table('employee_schedule') 
                    ->whereIn('schedule_id', $scheduleIdsToDelete)
                    ->delete(); 
                Schedule::whereIn('id', $scheduleIdsToDelete)->delete();
            }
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
                            'is_published' => false, 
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
                'message' => "Draft Jadwal untuk Minggu {$request->week_number} Tahun {$request->year} berhasil dibuat/ditimpa.",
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
            $query = Schedule::query();
            $schedules = $query->with([
                'employees' => function ($q) {
                    $q->with('user'); 
                },
                'shift'
            ])
            ->where('stall_id', $request->stall_id)
            ->whereBetween('date', [$period['start_date'], $period['end_date']])
            ->where(fn ($q) => $q->where('is_published', true)->orWhere('is_published', false)) // Tampilkan Published atau Draft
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
                    $endtime = substr($shiftDetail->finish_time, 0, -3);
                    foreach ($shiftSchedules as $scheduleEntry) {
                        foreach ($scheduleEntry->employees as $employee) {
                            $user = $employee->user; 
                            $avatarPath = null;
                            if ($employee->image) {
                                $avatarPath = url('storage/' . $employee->image);
                            }
                            $users[] = [
                                'id' => $user->id,          
                                'name' => $user->name,
                                'role' => $user->role_name ?? null, 
                                'avatar_path' => $avatarPath, 
                            ];
                        }
                    }
                    $slots[] = [
                        'time_slot_id' => $shiftId,
                        'time' => $startTime. ' - '. $endtime,
                        'users' => $users
                    ];
                }    
                $formattedSchedule[] = [
                    'date' => $date,
                    'slots' => $slots
                ];
            }
            return response()->json([
                'status' => 'success',
                'data' => $formattedSchedule
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => 'Validasi Gagal.', 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            \Log::error("Gagal mengambil jadwal: " . $e->getMessage(), ['exception' => $e]); 
            return response()->json([
                'message' => 'Gagal mengambil jadwal: ' . $e->getMessage(),
                'error_detail' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function swap(Request $request)
    {
        try {
            $request->validate([
                'stall_id'          => 'required|exists:stalls,id',
                'date'              => 'required|date_format:Y-m-d',
                'shift_id'          => 'required|integer',
                'old_employee_id'   => 'required|integer|exists:users,id', 
                'new_employee_id'   => 'required|integer|exists:users,id', 
            ]);
            $stallId = $request->stall_id;
            $date = $request->date;
            $shiftId = $request->shift_id;
            $oldUserId = $request->old_employee_id;
            $newUserId = $request->new_employee_id;
            $oldEmployee = Employees::where('user_id', $oldUserId)->first();
            $newEmployee = Employees::where('user_id', $newUserId)->first();
            if (!$oldEmployee || !$newEmployee) {
                return response()->json(['message' => 'Data Employee (ID Pegawai) yang sesuai dengan User ID tidak ditemukan.'], 404);
            }
            $oldEmployeeId = $oldEmployee->id;
            $newEmployeeId = $newEmployee->id;
            $scheduleEntry = Schedule::where('stall_id', $stallId)
                ->where('date', $date)
                ->where('shift_id', $shiftId)
                ->where('is_published', false) 
                ->first();
            if (!$scheduleEntry) {
                return response()->json(['message' => 'Draft jadwal tidak ditemukan untuk shift ini, atau jadwal sudah diterbitkan.'], 404);
            }
            $isWorkingThatDay = DB::table('employee_schedule')
                ->join('schedules', 'employee_schedule.schedule_id', '=', 'schedules.id')
                ->where('schedules.date', $date)
                ->where('employee_schedule.employee_id', $newEmployeeId) 
                ->where('schedule_id', '!=', $scheduleEntry->id) 
                ->exists();
                
            if ($isWorkingThatDay) {
                return response()->json(['message' => 'Pegawai baru ini sudah memiliki tugas di shift lain pada tanggal yang sama.'], 400);
            }
            DB::beginTransaction();
            $updatedRows = DB::table('employee_schedule')
                ->where('schedule_id', $scheduleEntry->id)
                ->where('employee_id', $oldEmployeeId)
                ->update(['employee_id' => $newEmployeeId]); 
            if ($updatedRows === 0) {
                DB::rollBack();
                return response()->json(['message' => 'Pegawai lama tidak ditemukan di shift ini.'], 404);
            }
            DB::commit();
            return response()->json(['message' => 'Penukaran pegawai berhasil dilakukan di Draft.'], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if (DB::transactionLevel() > 0) DB::rollBack();
            return response()->json(['message' => 'Validasi Gagal.', 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            if (DB::transactionLevel() > 0) DB::rollBack();
            \Log::error('Swap Pegawai Error: ' . $e->getMessage()); 
            return response()->json(['message' => 'Gagal melakukan swap pegawai: ' . $e->getMessage()], 500);
        }
    }

    public function publish(Request $request)
    {
        try {
            $request->validate([
                'stall_id'      => 'required|exists:stalls,id',
                'year'          => 'required|integer|min:2020',
                'week_number'   => 'required|integer|min:1|max:53',
            ]);
            $period = $this->getWeekRange($request->year, $request->week_number);
            DB::beginTransaction();
            Schedule::where('stall_id', $request->stall_id)
                ->whereBetween('date', [$period['start_date'], $period['end_date']])
                ->where('is_published', true)
                ->delete();
            $updatedCount = Schedule::where('stall_id', $request->stall_id)
                ->whereBetween('date', [$period['start_date'], $period['end_date']])
                ->where('is_published', false)
                ->update(['is_published' => true]);
            DB::commit();
            if ($updatedCount == 0) {
                return response()->json(['message' => 'Tidak ada draft jadwal untuk diterbitkan.'], 404);
            }
            return response()->json(['message' => "Jadwal Minggu {$request->week_number} berhasil Diterbitkan!"], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => 'Validasi Gagal.', 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal menerbitkan jadwal: ' . $e->getMessage()], 500);
        }
    }
}