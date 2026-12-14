<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function publicIndex()
    {
        $workshops = Workshop::orderBy('tanggal', 'desc')->get();
        return view('welcome', compact('workshops'));
    }

    public function index()
    {
        $workshops = Workshop::orderBy('id_workshop', 'desc')->get();
        $totalWorkshop = $workshops->count();
        return view('admin.dashboard', compact('workshops', 'totalWorkshop'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar'        => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'tema'          => 'required|string|max:255',
            'pembicara'     => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'tanggal'       => 'required|date',
            'penyelenggara' => 'required|string|max:255',
        ]);

        // Ubah gambar jadi teks agar tersimpan permanen di database
        $file = $request->file('gambar');
        $gambarBase64 = 'data:' . $file->getMimeType() . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));

        Workshop::create([
            'gambar'        => $gambarBase64,
            'tema'          => $request->tema,
            'pembicara'     => $request->pembicara,
            'lokasi'        => $request->lokasi,
            'tanggal'       => $request->tanggal,
            'penyelenggara' => $request->penyelenggara,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Data workshop berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $workshop = Workshop::findOrFail($id);
        return view('admin.edit', compact('workshop'));
    }

    public function update(Request $request, $id)
    {
        $workshop = Workshop::findOrFail($id);

        $request->validate([
            'gambar'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'tema'          => 'required|string|max:255',
            'pembicara'     => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'tanggal'       => 'required|date',
            'penyelenggara' => 'required|string|max:255',
        ]);

        $data = [
            'tema'          => $request->tema,
            'pembicara'     => $request->pembicara,
            'lokasi'        => $request->lokasi,
            'tanggal'       => $request->tanggal,
            'penyelenggara' => $request->penyelenggara,
        ];

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $data['gambar'] = 'data:' . $file->getMimeType() . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));
        }

        $workshop->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Data workshop berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $workshop = Workshop::findOrFail($id);
        $workshop->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Data workshop berhasil dihapus!');
    }

    public function exportPdf()
    {
        $workshops = Workshop::orderBy('tanggal', 'asc')->get();
        $pdf = Pdf::loadView('admin.pdf', compact('workshops'))->setPaper('a4', 'landscape');
        return $pdf->stream('laporan-data-workshop-it.pdf');
    }
}
