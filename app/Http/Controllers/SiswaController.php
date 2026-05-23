<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\File;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $data = Siswa::all();
        $mode = $request->mode;
        $edit = null;

        if ($mode == 'edit') {
            $edit = Siswa::find($request->id);
        }

        return view('siswa.index', compact('data', 'mode', 'edit'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:tb_siswa,nis',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'kelas' => 'required',
            'status' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $filename = '-';
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = 'SISWA_' . $request->nis . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/siswa'), $filename);
        }

        Siswa::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat ?? '-',
            'no_telp' => $request->no_telp ?? '-',
            'status' => $request->status,
            'foto' => $filename
        ]);

        return redirect('/siswa')->with('success', 'Data siswa berhasil didaftarkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nis' => 'required|unique:tb_siswa,nis,' . $id . ',id_siswa',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'kelas' => 'required',
            'status' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $siswa = Siswa::find($id);
        $filename = $siswa->foto;

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada berkas fisiknya
            if ($siswa->foto != '-' && File::exists(public_path('uploads/siswa/' . $siswa->foto))) {
                File::delete(public_path('uploads/siswa/' . $siswa->foto));
            }
            
            $file = $request->file('foto');
            $filename = 'SISWA_' . $request->nis . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/siswa'), $filename);
        }

        $siswa->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat ?? '-',
            'no_telp' => $request->no_telp ?? '-',
            'status' => $request->status,
            'foto' => $filename
        ]);

        return redirect('/siswa')->with('success', 'Biodata siswa berhasil diperbarui');
    }

    public function delete($id)
    {
        $siswa = Siswa::find($id);
        
        if ($siswa->foto != '-' && File::exists(public_path('uploads/siswa/' . $siswa->foto))) {
            File::delete(public_path('uploads/siswa/' . $siswa->foto));
        }

        $siswa->delete();
        return redirect('/siswa')->with('success', 'Data keanggotaan siswa berhasil dihapus');
    }
}