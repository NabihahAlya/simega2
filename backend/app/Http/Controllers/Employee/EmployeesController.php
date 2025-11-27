<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Employees;

class EmployeesController extends Controller
{
    public function index(){
        $employees = Employees::with('user.roles')->get();
        return response()->json(['data' => $employees]);
    }

    public function show($id){
        $employee = Employees::with('user.roles')->where('user_id', $id)->firstOrFail();

        return response()->json(['data' => $employee]);
    }

    public function store_employee(Request $request){
        $request->validate([
            'name'       => 'required',
            'email'      => 'required|email|unique:users,email',
            'role'       => 'nullable|string',
            'birth_date' => 'required|date',
            'nomor'      => 'required',
            'status'     => 'required',
            'photo'      => 'nullable|image|max:1024',
        ]);

        DB::transaction(function () use ($request) {
            $roleDipilih = 'employee';
            $passwordDefault = '12345678';

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($passwordDefault),
            ]);

            $user->assignRole($roleDipilih);

            $fotoPath = null;
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $extension = $file->getClientOriginalExtension();
                $fileName = $user->id . '.' . $extension;
                $fotoPath = $file->storeAs('pegawai', $fileName, 'public');
            }

            Employees::create([
                'user_id'       => $user->id,
                'date_of_birth' => $request->birth_date,
                'phone_number'  => $request->nomor,
                'status'        => $request->status,
                'image'         => $fotoPath,
            ]);
        });

        return response()->json(['message' => 'Sukses membuat User & Pegawai'], 201);
    }

    public function store_user(Request $request){
        $request->validate([
            'name'       => 'required',
            'email'      => 'required|email|unique:users,email',
            'role'       => 'nullable|string',
            'birth_date' => 'required|date',
            'nomor'      => 'required',
            'status'     => 'required',
            'photo'      => 'nullable|image|max:1024',
            'stalls'     => 'nullable|array',
            'stalls.*'   => 'exists:stalls,id',
        ]);

        if ($request->role === 'admin') {
            if (!auth()->user()->hasRole('superadmin')) {
                return response()->json(['message' => 'Anda tidak memiliki akses membuat akun Admin!'], 403);
            }
        }

        DB::transaction(function () use ($request) {
            $roleDipilih = $request->role;
            $passwordDefault = 'admin123';

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($passwordDefault),
            ]);

            $user->assignRole($roleDipilih);

            $fotoPath = null;
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $extension = $file->getClientOriginalExtension();
                $fileName = $user->id . '.' . $extension;
                $fotoPath = $file->storeAs('pegawai', $fileName, 'public');
            }

            Employees::create([
                'user_id'       => $user->id,
                'date_of_birth' => $request->birth_date,
                'phone_number'  => $request->nomor,
                'status'        => $request->status,
                'image'         => $fotoPath,
            ]);
        });

        return response()->json(['message' => 'Sukses membuat User, Pegawai & Penempatan Kedai'], 201);
    }

    public function update(Request $request, $id) {
        $pegawai = Employees::with('user')->where('user_id', $id)->first();
        if (!$pegawai) {
            return response()->json(['message' => 'Data pegawai tidak ditemukan'], 404);
        }

        $user = $pegawai->user;
        if ($user->hasRole('admin')) {
            if (!auth()->user()->can('update-admin')) {
                return response()->json(['message' => 'Akses Ditolak!'], 403);
            }
        } else {
            if (!auth()->user()->can('update-employee')) {
                return response()->json(['message' => 'Akses Ditolak!'], 403);
            }
        }

        if ($user) {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->save();
            if ($request->has('stalls')) {
                $user->stalls()->sync($request->stalls);
            }
        }

        $pegawai->phone_number = $request->nomor;
        $pegawai->date_of_birth = $request->birth_date;
        $pegawai->status = $request->status;

        if ($request->hasFile('photo')) {
            if ($pegawai->image && Storage::disk('public')->exists($pegawai->image)) {
                Storage::disk('public')->delete($pegawai->image);
            }
            $file = $request->file('photo');
            $extension = $file->getClientOriginalExtension();
            $fileName = $user->id . '.' . $extension;
            $path = $file->storeAs('pegawai', $fileName, 'public');
            $pegawai->image = $path;
        }
        
       $pegawai->save();
        
        return response()->json([
            'message' => 'Data berhasil diperbarui',
            'data' => $pegawai->load(['user.roles', 'stalls:id,name']) 
        ], 200);
    }

    public function destroy($id){
        $pegawai = Employees::where('user_id', $id)->first();
        if (!$pegawai) {
            return response()->json(['message' => 'Data pegawai tidak ditemukan'], 404);
        }

        $user = $pegawai->user;
        if ($user->hasRole('admin')) {
            if (!auth()->user()->can('delete-admin')) {
                return response()->json(['message' => 'Akses Ditolak!'], 403);
            }
        } else {
            if (!auth()->user()->can('delete-employee')) {
                return response()->json(['message' => 'Akses Ditolak!'], 403);
            }
        }

        try {
            DB::transaction(function () use ($pegawai, $user) {
                if ($pegawai->image && Storage::disk('public')->exists($pegawai->image)) {
                    Storage::disk('public')->delete($pegawai->image);
                }
                $pegawai->delete();
                if ($user) {
                    $user->stalls()->detach(); 
                    $user->delete();
                }
            });
            
            return response()->json([
                'message' => 'Data pegawai dan akun user berhasil dihapus'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function stalls() 
    {
        return $this->belongsToMany(Stall::class, 'employee_stall'); 
    }
}
