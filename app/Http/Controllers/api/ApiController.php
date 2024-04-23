<?php

namespace App\Http\Controllers\api;

use App\Models\Buku;
use App\Models\Role;
use App\Models\User;
use App\Models\Denda;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use App\Models\KoleksiPribadi;
use Illuminate\Support\Carbon;
use App\Models\KategoriBukuRelasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller; 
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\PersonalAccessToken;
use App\Jobs\CancelledPeminjamanEmailJob;
use App\Jobs\SendRequestPeminjamanEmailJob;

class ApiController extends Controller
{
    // AUTH : START
    public function loginApi(Request $request)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'username' => 'required',
                'password' => 'required',
            ], [
                'username.required' => 'Username wajib diisi!',
                'password.required' => 'Password wajib diisi!'
            ]);
    
            $login = [
                'username' => $request->username,
                'password' => $request->password,
            ];
    
            $user = User::with('roles')->where('username', $request->username)->first();

            if (!$user) {
                return response()->json(['status' => 500, 'message' => 'Akun tidak tersimpan dalam database']);
            }elseif($user->roles->role == 'superadmin' || $user->roles->role == 'admin'){
                return response()->json(['status' => 500, 'message' => "Kamu tidak punya permission untuk akses mobile"]);
            }elseif(!$user->is_enable){
                return response()->json(['status' => 500, 'message' => 'Akun anda tidak diperbolehkan akses aplikasi']);
            }else{
                $userData = [
                    'id' => $user->id,
                    'avatar' => $user->avatar,
                    'role' => $user->roles->role,
                    'username' => $user->username,
                    'email' => $user->email,
                    'password' => $user->password,
                    'nama_lengkap' => $user->nama_lengkap,
                    'is_enable' => $user->is_enable,
                    'created_at' => $user->created_at,  
                    'updated_at' => $user->updated_at,
                ];
            }

            if($user!='[]' && Hash::check($request->password, $user->password)){
                if ($user->roles->role === 'member') {
                    $token=$user->createToken('Personal Acces Token')->plainTextToken;
                    $response = [
                        'status' => 200,
                        'token' => $token,
                        'user' => $userData,
                        'message' => 'Login berhasil, selamat datang member!',
                    ];
                    DB::commit();
                    return response()->json($response);
                }
            }else{
                $response = [
                    'status' => 500,
                    'message' => 'Username atau password salah!',
                ];
                return response()->json($response);
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return response()->json(['status' => 500, 'message' => 'Error, mohon masukkan data yang valid']);
        }
    }

    public function checkTokenValidity()
    {
        try {
            $user = Auth::user();

            if ($user) {
                return response()->json([
                    'valid' => true,
                    'user' => $user,
                ]);
            } else {
                return response()->json([
                    'valid' => false,
                    'message' => 'Token is invalid or expired.',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => 'An error occurred while validating the token: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function registerApi(Request $request)
    {
        DB::beginTransaction();
        try {
            $validatedData = $request->validate([
                'email' => 'required|email|unique:users,email',
                'username' => 'required|string|unique:users,username',
            ], [
                'email.unique' => 'Email ini telah terdaftar.',
                'username.unique' => 'Username ini telah terdaftar.',
            ]);

            // Create user
            $user = User::create([
                'username' => $request->input('username'),
                'password' => Hash::make($request->input('password')),
                'email' => $request->input('email'),
                'nama_lengkap' => $request->input('nama_lengkap'),
                'alamat' => $request->input('alamat'),
                'jenis_kelamin' => $request->input('jenis_kelamin'),
                'tanggal_lahir' => $request->input('tanggal_lahir'),
                'no_telepon' => $request->input('no_telepon'),
                'avatar' => $urlAvatar ?? null,
                'is_enable' => true,
                'is_active' => false,
            ]);

            // Create role
            $role = Role::create([
                'user_id' => $user->id,
                'role' => 'member'
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Success',
                'data' => $user,
                'role' => $role,
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return response()->json(['status' => 500, 'message' => 'Error, terjadi kesalahan'], 500);
        }
    }

    public function logout(Request $request) {
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $token = PersonalAccessToken::findToken(request()->bearerToken());

            if ($token && $token->tokenable_id === $user->id) {
                $token->delete();
                DB::commit();
                return response()->json(['message' => 'Berhasil keluar'], 200);
            } else {
                return response()->json(['message' => 'Token autentikasi tidak ditemukan'], 400);
            }
        } catch (\Exception $e) {
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return response()->json(['status' => 500, 'message' => 'Error, terjadi kesalahan']);
        }
    }

    // AUTH : END

    // BUKU : START
    public function getBuku(Request $request){
        try {
            $userId = Auth::user()->id;
            $query = Buku::with('stokBuku','peminjaman','ulasanBuku')->orderBy('created_at', 'desc');
        
            if ($request->has('limit')) {
                $limit = $request->query('limit');
                $query->limit($limit);
            }
    
            $buku = $query->get();
    
            $response = [];
            foreach ($buku as $item) {
                $isBorrowed = $item->peminjaman->where('user_id', $userId)->whereIn('status_peminjaman', ['borrowed','late','fine'])->isNotEmpty();
                $ProsesPeminjaman = $item->peminjaman->where('user_id', $userId)->whereIn('status_peminjaman', ['pending', 'allowed'])->isNotEmpty();
    
                $isBookmarked = KoleksiPribadi::where('user_id', $userId)
                    ->where('buku_id', $item->id)
                    ->exists();
    
                $stokBukuBool = $item->stokBuku->jumlah_buku > 0 ? true : false;
                $kategoriBuku = KategoriBukuRelasi::with('kategoriBuku')->where('buku_id', $item->id)->get();
                $categories = [];
                foreach ($kategoriBuku as $kategori) {
                    $categories[] = $kategori->kategoriBuku->nama_kategori;
                }
                $totalRating = $item->ulasanBuku->avg('rating');

                $totalUlasan = $item->ulasanBuku->count();
    
                $response[] = [
                    'id' => $item->id,
                    'buku_id' => $item->id,
                    'judul' => $item->judul,
                    'cover' => $item->cover,
                    'penulis' => $item->penulis,
                    'penerbit' => $item->penerbit,
                    'tahun_terbit' => $item->tahun_terbit,
                    'jumlah_halaman' => $item->jumlah_halaman,
                    'deskripsi_buku' => $item->deskripsi_buku,
                    'kategori_buku' => $categories,
                    'rating' => $totalRating,
                    'total_ulasan' => $totalUlasan,
                    'is_enable_to_borrow' => $stokBukuBool,
                    'is_borrowed_by_user' => $isBorrowed,
                    'is_bookmarked_by_user' => $isBookmarked,
                    'waiting_peminjaman' => $ProsesPeminjaman
                ];
            }
    
            return response()->json([
                'status' => 200,
                'data' => $response,
            ]);
    
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'An error occurred while fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    
    // BUKU : END

    // KOLEKSI : START
    
    public function getKoleksiPribadi() {
        try {
            $userId = Auth::user()->id;
            $userCollections = KoleksiPribadi::with('buku')
                ->where('user_id', $userId)
                ->get();
                $totalbuku = 0;
    
            $response = [];
            foreach ($userCollections as $items) {
                $isBorrowed = $items->buku->peminjaman->where('user_id', $userId)->whereIn('status_peminjaman', ['borrowed','late','fine'])->isNotEmpty();
                $isBookmarked = KoleksiPribadi::where('user_id', $userId)
                    ->where('buku_id', $items->buku_id)
                    ->exists();
                $stokBukuBool = $items->buku->stokBuku->jumlah_buku > 0;
                $kategoriBuku = KategoriBukuRelasi::with('kategoriBuku')->where('buku_id', $items->buku_id)->get();
                $categories = [];
                foreach ($kategoriBuku as $kategori) {
                    $categories[] = $kategori->kategoriBuku->nama_kategori;
                }
                $totalRating = $items->buku->ulasanBuku->avg('rating');
                $totalUlasan = $items->buku->ulasanBuku->count();
                $ProsesPeminjaman = $items->buku->peminjaman->where('user_id', $userId)->whereIn('status_peminjaman', ['pending', 'allowed'])->isNotEmpty();
    
                $response[] = [
                    'id' => $items->id,
                    'buku_id' => $items->buku_id,
                    'judul' => $items->buku->judul,
                    'cover' => $items->buku->cover,
                    'penulis' => $items->buku->penulis,
                    'penerbit' => $items->buku->penerbit,
                    'tahun_terbit' => $items->buku->tahun_terbit,
                    'jumlah_halaman' => $items->buku->jumlah_halaman,
                    'deskripsi_buku' => $items->buku->deskripsi_buku,
                    'kategori_buku' => $categories,
                    'rating' => $totalRating,
                    'total_ulasan' => $totalUlasan,
                    'is_enable_to_borrow' => $stokBukuBool,
                    'is_borrowed_by_user' => $isBorrowed,
                    'is_bookmarked_by_user' => $isBookmarked,
                    'waiting_peminjaman' => $ProsesPeminjaman,
                ];
            }

            if($userCollections){
                $totalbuku = $userCollections->count();
            }
    
            return response()->json([
                'status' => 200,
                'data' => $response,
                'total_buku' => $totalbuku
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'An error occurred while fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    public function checkKoleksiPribadi($id) {
        try {
            $user = Auth::user();
            $koleksiBuku = KoleksiPribadi::with('buku')->where('user_id', $user->id)->where('buku_id', $id)->first();
            $bukunya = Buku::findOrFail($id);
            $isInCollection = $koleksiBuku !== null;
    
            return response()->json([
                'status' => 200,
                'judul' => $bukunya->judul,
                'is_in_collection' => $isInCollection,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'An error occurred while fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }
    

    public function tambahKoleksiPribadi(Request $request) {
        DB::beginTransaction();

        try {
            $user = Auth::user();
            
            $koleksi = KoleksiPribadi::create([
                'user_id' => $user->id,
                'buku_id' => $request->buku_id
            ]);
            
            DB::commit();
            return response()->json([
                'status' => 200,
                'data' => $koleksi,
                'message' => 'Buku berhasil ditambahkan dalam koleksi'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 500,
                'message' => 'An error occurred while fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function hapusKoleksiPribadi(Request $request, $id) {
        DB::beginTransaction();

        try {
            $user = Auth::user();
            $koleksi = KoleksiPribadi::where('user_id', $user->id)->where('buku_id', $id)->first();
            $koleksi->delete();

            DB::commit();
            return response()->json([
                'status' => 200,
                'data' => $koleksi,
                'message' => 'Buku berhasil dihapus dalam koleksi'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 500,
                'message' => 'An error occurred while fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }

    // KOLEKSI : END

    // PEMINJAMAN : START
    
    public function getPeminjaman(Request $request) {
        try {
            $user = Auth::user();

            $query = Peminjaman::with('buku')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'asc');

            if ($request->has('status_peminjaman')) {
                $types = $request->status_peminjaman;
                if (!is_array($types)) {
                    $types = explode(',', $types);
                }
    
                $query->whereIn('status_peminjaman', $types);
            }

            if ($request->has('limit')) {
                $limit = $request->query('limit');
                $query->limit($limit);
            }

            $peminjamanData = $query->get();
    
            if ($peminjamanData->isEmpty()) {
                return response()->json([
                    'is_null' => 'yes',
                    'message' => 'User tidak memiliki peminjaman buku pada saat ini.',
                ]);
            }
    
            $response = [];
    
            foreach ($peminjamanData as $peminjaman) {
                $kategoriBuku = KategoriBukuRelasi::with('buku', 'kategoriBuku')
                    ->where('buku_id', $peminjaman->buku_id)
                    ->get();
    
                $categories = [];
                foreach ($kategoriBuku as $item) {
                    $categories[] = $item->kategoriBuku->nama_kategori;
                }
    
                $isEnableToBorrow = $peminjaman->buku->stokBuku->jumlah_buku > 0;
    
                $isBorrowedByUser = Peminjaman::where('user_id', $user->id)
                    ->where('buku_id', $peminjaman->buku_id)
                    ->exists();
    
                $isBookmarkedByUser = KoleksiPribadi::where('user_id', $user->id)
                    ->where('buku_id', $peminjaman->buku_id)
                    ->exists();
    
                $rating = UlasanBuku::where('buku_id', $peminjaman->buku_id)
                    ->avg('rating');
    
                $totalUlasan = UlasanBuku::where('buku_id', $peminjaman->buku_id)
                    ->count();

                if ($peminjaman->status_peminjaman === 'returned') {
                    $hasReviewed = UlasanBuku::where('buku_id', $peminjaman->buku_id)
                        ->where('user_id', $user->id)
                        ->exists();
                } else {
                    $hasReviewed = false;
                }
    
                $response[] = [
                    'id' => $peminjaman->id,
                    'peminjaman_id' => $peminjaman->id,
                    'user_id' => $peminjaman->user_id,
                    'status_peminjaman' => $peminjaman->status_peminjaman,
                    'tanggal_peminjaman' => $peminjaman->tanggal_peminjaman,
                    'tanggal_pengembalian' => $peminjaman->tanggal_pengembalian,
                    'jumlah_buku' => $peminjaman->jumlah_buku,
                    'keterangan_lainnya' => $peminjaman->keterangan_lainnya,
                    'kode_peminjaman' => $peminjaman->kode_peminjaman,
                    'buku_id' => $peminjaman->buku_id,
                    'judul' => $peminjaman->buku->judul,
                    'cover' => $peminjaman->buku->cover,
                    'penulis' => $peminjaman->buku->penulis,
                    'penerbit' => $peminjaman->buku->penerbit,
                    'tahun_terbit' => $peminjaman->buku->tahun_terbit,
                    'jumlah_halaman' => $peminjaman->buku->jumlah_halaman,
                    'deskripsi_buku' => $item->deskripsi_buku,
                    'kategori_buku' => $categories,
                    'is_enable_to_borrow' => $isEnableToBorrow,
                    'is_borrowed_by_user' => $isBorrowedByUser,
                    'is_bookmarked_by_user' => $isBookmarkedByUser,
                    'has_reviewed' => $hasReviewed,
                    'rating' => $rating,
                    'total_ulasan' => $totalUlasan,
                    'created_at' => $peminjaman->created_at,
                ];

     
            }
    
            return response()->json([
                'status' => 200,
                'data' => $response,
            ])->header('Authorization', 'Bearer ' . $user->api_token);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'An error occurred while fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storePeminjaman(Request $request) {
        DB::beginTransaction();

        try {
            $user = Auth::user();
            $currentDateTime = Carbon::now();
            $namaLengkap = $user->nama_lengkap;
            $words = explode(" ", $namaLengkap);
            $acronym = "";
            foreach ($words as $word) {
                $acronym .= strtoupper(substr($word, 0, 1));
            }
            $uniqueId = substr(uniqid(), -4);
            $kodePeminjaman = $acronym . '-' . $currentDateTime->format('dmY') . '-' . $uniqueId;
            
            $peminjaman = Peminjaman::create([
                'user_id' => $user->id,
                'buku_id' => $request->buku_id,
                'tanggal_peminjaman' => $request->tanggal_peminjaman,
                'tanggal_pengembalian' => $request->tanggal_pengembalian,
                'status_pengembalian' => 'pending',
                'kode_peminjaman' => $kodePeminjaman,
                'jumlah_buku' => 1,
                'keterangan_lainnya' => null,
                'is_enable' => true,
            ]);

            
            $admins = User::whereHas('roles', function ($query) {
                $query->where('role',  'admin');
            })->get();
            
            
            foreach ($admins as $admin) {
        
                Queue::push(new SendRequestPeminjamanEmailJob($peminjaman, $user, $admin));
            }   

            DB::commit();
            return response()->json([
                'status' => 200,
                'data' => $peminjaman,
                'message' => 'Jadwal peminjaman buku berhasil dibuat'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 500,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function cancelPeminjaman(Request $request, $id) {
        DB::beginTransaction();
    
        try {
            $user = Auth::user();
            $currentDateTime = Carbon::now();
            $keteranganLainnya = $request->input('keterangan_lainnya');
            $peminjaman = Peminjaman::with('buku', 'user', 'denda')->findOrFail($id);
    
            if ($peminjaman->status_peminjaman !== 'pending') {
                return response()->json([
                    'status' => 400,
                    'message' => 'Unable to cancel. Peminjaman status is not pending.',
                ], 400);
            }
    
            $peminjaman->update([
                'status_peminjaman' => 'cancelled',
                'keterangan_lainnya' => $keteranganLainnya,
            ]);

            $admins = User::whereHas('roles', function ($query) {
                $query->where('role',  'admin');
            })->get();
            
            
            foreach ($admins as $admin) {
        
                Queue::push(new CancelledPeminjamanEmailJob($peminjaman, $user, $admin));
            }   
    
            DB::commit();
            return response()->json([
                'status' => 200,
                'data' => $peminjaman,
                'message' => 'Jadwal peminjaman buku berhasil dicancel',
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 500,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function updatePeminjaman(Request $request, $id) {
        DB::beginTransaction();
    
        try {
            $user = Auth::user();
            $currentDateTime = Carbon::now();
            
            $tanggalPeminjaman = $request->input('tanggal_peminjaman');
            $tanggalPengembalian = $request->input('tanggal_pengembalian');

            $peminjaman = Peminjaman::with('buku', 'user', 'denda')->findOrFail($id);
    
            if ($peminjaman->status_peminjaman !== 'pending') {
                return response()->json([
                    'status' => 400,
                    'message' => 'Unable to update. Peminjaman status is not pending.',
                ], 400);
            }
    
            $peminjaman->update([
                'tanggal_peminjaman' => $tanggalPeminjaman,
                'tanggal_pengembalian' => $tanggalPengembalian,
            ]);

    
            DB::commit();
            return response()->json([
                'status' => 200,
                'data' => $peminjaman,
                'message' => 'Jadwal peminjaman buku berhasil diupdate',
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return response()->json([
                'status' => 500,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    // PEMINJAMAN : END

    // ULASAN BUKU : START
    public function getUlasanBuku(Request $request, $id){
        try {
            $userId = Auth::user()->id;
            $query = UlasanBuku::with('buku','user')->where('buku_id', $id)->orderBy('created_at', 'desc');
        
            if ($request->has('limit')) {
                $limit = $request->query('limit');
                $query->limit($limit);
            }
    
            $ulasanUser = $query->get();
            $isReviewed = $ulasanUser->where('user_id', $userId)->first();
            $ulasanSendiri = [];

            if($isReviewed){
                $ulasanSendiri = [
                    'id' => $isReviewed->id,
                    'rating' => $isReviewed->rating,
                    'username' => $isReviewed->user->username, 
                    'ulasan' => $isReviewed->ulasan,
                    'judul' => $isReviewed->buku->judul,
                    'created_at' => $isReviewed->created_at,
                ];
            }
    
            $response = [];
            foreach ($ulasanUser as $item) {
                $response[] = [
                    'id' => $item->id,
                    'rating' => $item->rating,
                    'username' => $item->user->username, 
                    'ulasan' => $item->ulasan,
                    'judul' => $item->buku->judul,
                    'created_at' => $item->created_at,
                ];
            }

            return response()->json([
                'status' => 200,
                'data' => $response,
                'ulasanUser' => $ulasanSendiri
            ]);
   
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'An error occurred while fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeUlasanBuku(Request $request) {
        DB::beginTransaction();

        try {
            $user = Auth::user();
            
            $ulasan = UlasanBuku::create([
                'user_id' => $user->id,
                'buku_id' => $request->input('buku_id'),
                'ulasan' => $request->input('ulasan'),
                'rating' => $request->input('rating'),
            ]);

            DB::commit();
            return response()->json([
                'status' => 200,
                'data' => $ulasan,
                'message' => 'Ulasan buku berhasil dibuat'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 500,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function updateUlasanBuku(Request $request, $id) {
        DB::beginTransaction();
    
        try {
            $user = Auth::user();
            $currentDateTime = Carbon::now();
            
            $ulasanBukunya = $request->input('ulasan');
            $ratingNya = $request->input('rating');

            $ulasan = UlasanBuku::find($id);
    
            $ulasan->update([
                'ulasan' => $ulasanBukunya,
                'rating' => $ratingNya,
            ]);
    
            DB::commit();
            return response()->json([
                'status' => 200,
                'data' => $ulasan,
                'message' => 'Ulasan buku berhasil update',
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('An error occurred: ' . $e->getMessage());
            \Log::error('File: ' . $e->getFile());
            \Log::error('Line: ' . $e->getLine());
            return response()->json([
                'status' => 500,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }


    // ULASAN BUKU : END

    // DENDA : START
    
    public function getDenda(Request $request){
        try {
            $userId = Auth::user()->id;
            $query = Denda::with('peminjaman','user')->where('user_id', $userId)->orderBy('created_at', 'desc');
        
            if ($request->has('limit')) {
                $limit = $request->query('limit');
                $query->limit($limit);
            }
    
            $denda = $query->get();
    
            $response = [];
            foreach ($denda as $item) {
    
                $response[] = [
                    'id' => $item->id,
                    'denda_id' => $item->id,
                    'kategori_denda' => $item->kategori_denda,
                    'total_denda' => $item->total_denda,
                    'status_denda' => $item->status_denda,
                    'kategori_denda' => $item->kategori_denda,
                    'jumlah_dibayar' => $item->jumlah_dibayar,
                    'created_at' => $item->created_at,
                    'status_peminjaman' => $item->peminjaman->status_peminjaman,
                    'kode_peminjaman' => $item->peminjaman->kode_peminjaman,
                    'tanggal_peminjaman' => $item->peminjaman->tanggal_peminjaman,
                    'tanggal_pengembalian' => $item->peminjaman->tanggal_pengembalian,
                    'judul' => $item->peminjaman->buku->judul,
                    'cover' => $item->peminjaman->buku->cover,
                    'penulis' => $item->peminjaman->buku->penulis,
                    'penerbit' => $item->peminjaman->buku->penerbit,
                    'tahun_terbit' => $item->peminjaman->buku->tahun_terbit,
                ];
            }
    
            return response()->json([
                'status' => 200,
                'data' => $response,
            ]);
    
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'An error occurred while fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }


    public function getProfile(Request $request){
        try {
            $userId = Auth::user()->id;
            $user = User::with('roles','koleksiPribadi','ulasanBuku','peminjaman')->orderBy('created_at', 'desc')->findOrFail($userId);
        
                $response = [
                    'id' => $user->id,
                    'user_id' => $user->id,
                    'role' => $user->roles->role,
                    'email' => $user->email,
                    'username' => $user->username,
                    'password' => $user->password,
                    'nama_lengkap' => $user->nama_lengkap,
                    'alamat' => $user->alamat,
                    'no_telepon' => $user->no_telepon,
                    'tanggal_lahir' => $user->tanggal_lahir,
                    'jenis_kelamin' => $user->jenis_kelamin,
                    'is_active' => $user->is_active,
                    'avatar' => $user->avatar,
                    'is_enable' => $user->is_enable,
                ];
    
            return response()->json([
                'status' => 200,
                'data' => $response,
            ]);
    
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'An error occurred while fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }


    

    // INI SEMUA BUAT TESTING AJA

}
