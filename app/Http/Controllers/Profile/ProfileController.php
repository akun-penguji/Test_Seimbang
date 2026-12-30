<?php

namespace App\Http\Controllers\Profile;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Dashboard'       => route('dashboard'),
            'Profile'         => null
        ]); 

        $user = Auth::user();
        $skpd = $this->skpd();
        $level = Auth::user()->roles->pluck('uraian')[0];
        $filesk_exist = Auth::user()->filesk ? Storage::exists('file_sk/' . Auth::user()->filesk) : false;
        if(Auth::user()->foto){
            if(file_exists(public_path('storage/profile/' . Auth::user()->id . '/' . Auth::user()->foto))){
                $foto = asset('storage/profile/' . Auth::user()->id . '/' . Auth::user()->foto);
            }else{
                $foto = asset('assets/images/avatar-def.jpg');
            }
        }else{
            $foto = asset('assets/images/avatar-def.jpg');
        }

        return view('profile.index', compact('breadcrumb', 'user', 'skpd', 'level', 'filesk_exist', 'foto'));
    }

    public function update(Request $request) 
    {
        $id = Auth::user()->id;
        
        // Ambil data pengguna
        $pengguna = User::findOrFail($id);

        // Validasi dasar
        $validate = [
            'email'     => 'required|email:dns',
            'nama'      => 'required|max:50',
            'phone'     => 'required',
            'whatsapp'  => 'required'
        ];

        // Jika pengguna ingin mengubah password, validasi password lama dan baru
        if ($request->password) {
            $validate['current_password'] = [
                'required',
                function ($attribute, $value, $fail) use ($pengguna) {
                    if (!Hash::check($value, $pengguna->password)) {
                        $fail('Password lama tidak sesuai.');
                    }
                }
            ];
            $validate['password'] = [
                'required',
                'min:8',
                'same:konfirmasi_password',
                'regex:/[a-z]/', // Huruf kecil
                'regex:/[A-Z]/', // Huruf besar
                'regex:/[0-9]/', // Angka
                'regex:/[@$!%*?&]/' // Karakter spesial
            ];
            $validate['konfirmasi_password'] = 'required|min:8';
        }

        // Jika user memiliki role dengan detail tambahan, tambahkan validasi tambahan
        if (Auth::user()->roles->pluck('detailinfo')[0]) {
            $validate = array_merge($validate, [
                'jabatan'   => 'required',
                'golongan'  => 'required',
                'alamat'    => 'required',
                'nip'       => 'nullable|digits:18',
                'nik'       => 'nullable|digits:16'
            ]);
        }

        $messages = [
            'password.regex'  => 'Password harus mengandung huruf besar, huruf kecil, angka, dan karakter spesial (@$!%*?&).',
        ];

        // Jalankan validasi
        $request->validate($validate, $messages);

        DB::beginTransaction();
        try {
            // Ambil data yang akan diperbarui
            $data = Arr::only($request->all(), ['email', 'nama', 'phone', 'alamat', 'jabatan', 'golongan']);
            
            $data['whatsapp'] = format_whatsapp($request->whatsapp) ?? null;

            // Cek apakah nomor WhatsApp berubah
            if ($pengguna->whatsapp !== $data['whatsapp']) {
                $data['whatsapp_verify_at'] = null;
            }

            // Jika password baru diisi, hash password sebelum menyimpannya
            if ($request->password) {
                $data['password'] = Hash::make($request->password);
            }

            // Simpan NIP atau NIK berdasarkan status PNS
            if ($pengguna->pns) {
                $data['nip'] = $request->nip ?? null;
                $data['nik'] = null;
            } else {
                $data['nik'] = $request->nik ?? null;
                $data['nip'] = null;
            }

            // Update status
            $data['updated_at'] = now();
            $data['updated_by'] = Auth::id();

            // Update data pengguna
            $pengguna->update($data);

            DB::commit();
            Artisan::call('cache:clear');

            return response()->json(['status' => 'success', 'message' => 'Profil berhasil diperbarui', 'redirect' => url()->previous()]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => 'Data gagal disimpan', 'error' => $e->getMessage()]);
        }
    }

    public function profileUpload(Request $request)
    {
        DB::beginTransaction();
		try {
            
            if ($request->base64image || $request->base64image != '0') {
                $image_parts = explode(";base64,", $request->base64image);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);
                $filename = Str::uuid() . '.'. $image_type;
                DB::table('public.users')->where('id', Auth::user()->id)->update(['foto' => $filename]);
                if(Auth::user()->foto){
                    Storage::disk('minio_utility')->delete('profile/' . Auth::user()->id . '/' . Auth::user()->foto);
                }
                Storage::put('public/profile/' . Auth::user()->id . '/' . $filename, $image_base64);
                Storage::disk('minio_utility')->put('profile/' . Auth::user()->id . '/' . $filename, $image_base64);
            }else{
                return response()->json([
                    'status'    => 'error',
                    'message'   => 'Data gagal disimpan'
                ]); 
            }
            
			DB::commit();
            return response()->json([
                'status'    => 'success',
                'message'   => 'Data berhasil disimpan'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal disimpan'
            ]);
		}
    }
    
}
