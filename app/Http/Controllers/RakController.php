<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rak;

class RakController extends Controller
{
    public function index(Request $request)
    {
        $data = Rak::all();

        $mode = $request->mode;
        $edit = null;

        if ($mode == 'edit') {
            $edit = Rak::find($request->id);
        }

        return view('rak.index', compact('data', 'mode', 'edit'));
    }

    public function store(Request $request)
    {
        Rak::create([
            'nama_rak' => $request->nama_rak,
            'lokasi' => $request->lokasi
        ]);

        return redirect('/rak')->with('success', 'Data rak berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $rak = Rak::find($id);

        $rak->update([
            'nama_rak' => $request->nama_rak,
            'lokasi' => $request->lokasi
        ]);

        return redirect('/rak')->with('success', 'Data rak berhasil diupdate');
    }

    public function delete($id)
    {
        Rak::find($id)->delete();

        return redirect('/rak')->with('success', 'Data rak berhasil dihapus');
    }
}