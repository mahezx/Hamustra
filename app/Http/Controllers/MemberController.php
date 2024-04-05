<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index()
    {
        $member = User::whereHas('roles', function ($query) {
            $query->where('role', 'member');
        })->get();

        return view('user.member.index', compact('member'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with('roles')->find($id);
        return view('user.member.detail', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::with('roles')->find($id);
        return view('user.member.edit',  compact('user'));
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
    
            DB::commit();
            
            return redirect()->route('user.member')->with(['success' => "User berhasil diupdate"]);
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
            return redirect()->route('user.member')->with(['success' => "User berhasil dihapus"]);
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

            $user->is_enable = $user->is_enable ? false : true;
            $user->save();

            $role->is_enable = $role->is_enable ? false : true;
            $role->save();

            DB::commit();
            return redirect()->route('user.member')->with(['success' => "Status user berhasil diganti"]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return back()->with(['error' => "Terjadi error ketika memproses perintahmu. Tolong coba lagi."]);
        }
    }
}
