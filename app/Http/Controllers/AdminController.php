<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $admin = User::whereHas('roles', function ($query) {
            $query->whereIn('role', ['superadmin', 'admin']);
        })->get();

        return view('user.admin.index', compact('admin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $validatedData = $request->validate([
                'namaLengkap' => 'required|string',
                'alamatRumah' => 'required|string',
                'jenisKelamin' => 'required|in:laki-laki,perempuan',
                'tanggalLahir' => 'required|date',
                'noTelepon' => 'required|string',
                'alamatEmail' => 'required|email|unique:users,email',
                'username' => 'required|string|unique:users,username',
                'password' => 'required|string|min:8',
                'role' => 'required|in:superadmin,admin',
            ]);

            if ($request->hasFile('avatar')) {
                $photo = $request->file('avatar');
                $destinationPath = 'public/avatar';
                $filename = 'avatar_' . uniqid() . '_' . time() . '.' . $photo->getClientOriginalExtension();
                $urlAvatar = 'avatar/' . $filename;
                $storedPath = $photo->storeAs($destinationPath, $filename);
            }

            
            // Create user
            $user = User::create([
                'username' => $validatedData['username'],
                'password' => Hash::make($validatedData['password']),
                'email' => $validatedData['alamatEmail'],
                'nama_lengkap' => $validatedData['namaLengkap'],
                'alamat' => $validatedData['alamatRumah'],
                'jenis_kelamin' => $validatedData['jenisKelamin'],
                'tanggal_lahir' => $validatedData['tanggalLahir'],
                'no_telepon' => $validatedData['noTelepon'],
                'avatar' => $urlAvatar ?? null,
                'is_enable' => true,
                'is_active' => false,
                
            ]);

            // Create role
            $role = Role::create([
                'user_id' => $user->id,
                'role' => $validatedData['role'],
            ]);
    
            DB::commit();
            
            return redirect()->route('user.admin')->with(['success' => "User baru berhasil ditambahkan"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with('roles')->find($id);
        return view('user.admin.detail', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::with('roles')->find($id);
        return view('user.admin.edit',  compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        DB::beginTransaction();

        try {
            $user = User::findOrFail($id);
            $role = Role::where('user_id', $user->id)->first();
            $old_avatar = $user->avatar;
            $input = $request->all();

            if ($request->hasFile('avatar')) {
                $photo = $request->file('avatar');
                $destinationPath = 'public/avatar';
                $filename = 'avatar_' . uniqid() . '_' . time() . '.' . $photo->getClientOriginalExtension();
                $urlAvatar = 'avatar/' . $filename;
                $storedPath = $photo->storeAs($destinationPath, $filename);
            
                $input['avatar'] = $urlAvatar;
            
                if ($old_avatar) {
                    Storage::delete('public/' . $old_avatar);
                }

            } else {
                $input['avatar'] = $old_avatar;
            }

            $user->update([
                'username' => $input['username'],
                'password' => Hash::make($input['password']),
                'email' => $input['alamatEmail'],
                'nama_lengkap' => $input['namaLengkap'],
                'alamat' => $input['alamatRumah'],
                'jenis_kelamin' => $input['jenisKelamin'],
                'tanggal_lahir' => $input['tanggalLahir'],
                'no_telepon' => $input['noTelepon'],
                'avatar' => $input['avatar'],
                'is_enable' => true,
                'is_active' => false,
            ]);

            // Create role
            $role->update([
                'user_id' => $user->id,
                'role' => $input['role'],
            ]);
    
            DB::commit();
            
            return redirect()->route('user.admin')->with(['success' => "User berhasil diupdate"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }

    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($id);
            $role = Role::where('user_id', $user->id)->delete(); 
            $user->delete();
            
            DB::commit();
            return redirect()->route('user.admin')->with(['success' => "User berhasil dihapus"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->withInput()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }
    

    public function change_status(string $id)
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($id);
            $role = Role::where('user_id',$user->id)->first();

            $user->is_enable = $user->is_enable ? 0 : 1;
            $user->save();

            $role->is_enable = $role->is_enable ? 0 : 1;
            $role->save();

            DB::commit();
            return redirect()->route('user.admin')->with(['success' => "Status user berhasil diganti"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }
}
