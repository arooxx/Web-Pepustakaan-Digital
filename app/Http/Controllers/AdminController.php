<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $data = Admin::all();

        $mode = $request->mode; // create | edit | null
        $edit = null;

        if ($mode == 'edit') {
            $edit = Admin::find($request->id);
        }

        return view('admin.index', compact('data', 'mode', 'edit'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        Admin::create([
            'nama' => $request->nama,
            'role' => $request->role,
            'username' => $request->username,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/admin')->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $admin = Admin::find($id);
        return view('admin.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::find($id);

        $data = [
            'nama' => $request->nama,
            'role' => $request->role,
            'username' => $request->username
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect('/admin')->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        Admin::find($id)->delete();
        return redirect('/admin')->with('success', 'Data berhasil dihapus');
    }
}
?>