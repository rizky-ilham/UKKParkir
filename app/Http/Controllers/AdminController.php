<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index(){
       $users = User::all();
       $logs = LogAktivitas::latest('id_log')->limit(5)->get();

       return view('admin', compact('users','logs'));
    }

     // FORM TAMBAH
    public function create()
    {
        return view('admin_create');
    }

    // SIMPAN USER
   public function store(Request $request)
    {
        try {

             // VALIDASI WAJIB
            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:8',
                'role' => 'required'
            ], [
                'name.required' => 'Nama wajib diisi',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah digunakan',
                'password.required' => 'Password wajib diisi',
                'password.min' => 'Password minimal 8 karakter',
                'role.required' => 'Role wajib dipilih'
            ]);

            // SIMPAN DATA (WAJIB pakai variabel)
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => $request->role
            ]);

            // LOG
            LogAktivitas::create([
                'id_user' => Auth::id(),
                'aktivitas' => 'Menambahkan user: '.$user->name
            ]);

            return redirect('/admin')->with('success', 'Data berhasil ditambahkan');

        } catch (\Exception $e) {
            return redirect('/admin/create')->with('error', 'Gagal menambahkan data');
        }
    }
    // FORM EDIT
    public function edit($id)
    {
        $user = User::find($id);
        return view('admin_edit', compact('user'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        try {

            // VALIDASI (DITAMBAHIN)
            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$id,
                'password' => 'nullable|min:8',
                'role' => 'required'
            ], [
                'name.required' => 'Nama wajib diisi',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah digunakan',
                'password.min' => 'Password minimal 8 karakter',
                'role.required' => 'Role wajib dipilih'
            ]);

            $user = User::find($id);

            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
            ];

            if ($request->password) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            LogAktivitas::create([
                'id_user' => Auth::id(),
                'aktivitas' => 'Mengedit user: '.$user->name
            ]);

            // TAMBAH SUCCESS
            return redirect('/admin')->with('success', 'Data berhasil diubah');

        } catch (\Exception $e) {

            // TAMBAH ERROR
            return redirect()->back()->with('error', 'Gagal mengubah data');
        }
    }

    // DELETE
    public function delete($id)
    {
        $user = User::find($id);

        LogAktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Menghapus user: '.$user->name
        ]);

        $user->delete();
        return redirect('/admin');
    }
    
}

