<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use App\Exports\MemberExport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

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
        $peminjaman = Peminjaman::with('buku')->where('user_id', $id)->where('status_peminjaman', 'returned')->take(5)
        ->get();;
        return view('user.member.detail', compact('user', 'peminjaman'));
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

    public function change_status($id)
    {
        DB::beginTransaction();
        try {
            $user = User::findOrFail($id);
            $role = Role::where('user_id',$user->id)->first();

            if($user->id == Auth::user->id){
                return back()->with(['error' => "Tidak bisa menonaktifkan dirimu sendiri!"]);
            }

            $user->is_enable = $user->is_enable ? false : true;
            $user->save();

            $role->is_enable = $role->is_enable ? false : true;
            $role->save();

            DB::commit();
            return response()->json(['message' => 'Status user berhasil diubah!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return response()->json(['message' => 'Gagal mengubah status user', 'error' => $e->getMessage()], 500);
        }
        
    }

    public function exportMember()
    {
        return Excel::download(new MemberExport(), 'Data-Member.xlsx');
    }
    
}
