<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    // 1. Halaman Publik (Tanpa Login)
    public function publicIndex()
    {
        $workshops = Workshop::orderBy('tanggal', 'desc')->get();
        return view('welcome', compact('workshops'));
    }

    // 2. Dashboard Admin (Daftar Data + DataTables)
    public function index()
    {
        $workshops = Workshop::orderBy('id_workshop', 'desc')->get();
        $totalWorkshop = $workshops->count();
        return view('admin.dashboard', compact('workshops', 'totalWorkshop'));
    }

    // Halaman Form Tambah Data
    public function create()
    {
        return view('admin.create');
    }

    // Proses Simpan Data Baru + Validasi + Upload Gambar
    public function store(Request $request)
    {
        $request->validate([
            'gambar'        => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'tema'          => 'required|string|max:255',
            'pembicara'     => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'tanggal'       => 'required|date',
            'penyelenggara' => 'required|string|max:255',
        ], [
            'gambar.required'        => 'Gambar poster workshop wajib diunggah!',
            'gambar.image'           => 'File harus berupa gambar!',
            'gambar.mimes'           => 'Format gambar harus jpeg, png, jpg, atau webp!',
            'gambar.max'             => 'Ukuran gambar maksimal 2MB!',
            'tema.required'          => 'Tema workshop wajib diisi!',
            'pembicara.required'     => 'Nama pembicara wajib diisi!',
            'lokasi.required'        => 'Lokasi workshop wajib diisi!',
            'tanggal.required'       => 'Tanggal pelaksanaan wajib diisi!',
            'penyelenggara.required' => 'Nama penyelenggara wajib diisi!',
        ]);

        $file = $request->file('gambar');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/workshops'), $namaFile);
        $gambarPath = 'uploads/workshops/' . $namaFile;

        Workshop::create([
            'gambar'        => $gambarPath,
            'tema'          => $request->tema,
            'pembicara'     => $request->pembicara,
            'lokasi'        => $request->lokasi,
            'tanggal'       => $request->tanggal,
            'penyelenggara' => $request->penyelenggara,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Data workshop berhasil ditambahkan!');
    }

    // Halaman Form Edit Data
    public function edit($id)
    {
        $workshop = Workshop::findOrFail($id);
        return view('admin.edit', compact('workshop'));
    }

    // Proses Update Data, validasi, ganti gambar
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
        ], [
            'gambar.image'           => 'File harus berupa gambar!',
            'gambar.mimes'           => 'Format gambar harus jpeg, png, jpg, atau webp!',
            'gambar.max'             => 'Ukuran gambar maksimal 2MB!',
            'tema.required'          => 'Tema workshop wajib diisi!',
            'pembicara.required'     => 'Nama pembicara wajib diisi!',
            'lokasi.required'        => 'Lokasi workshop wajib diisi!',
            'tanggal.required'       => 'Tanggal pelaksanaan wajib diisi!',
            'penyelenggara.required' => 'Nama penyelenggara wajib diisi!',
        ]);

        $data = [
            'tema'          => $request->tema,
            'pembicara'     => $request->pembicara,
            'lokasi'        => $request->lokasi,
            'tanggal'       => $request->tanggal,
            'penyelenggara' => $request->penyelenggara,
        ];

        if ($request->hasFile('gambar')) {
            if ($workshop->gambar && file_exists(public_path($workshop->gambar))) {
                unlink(public_path($workshop->gambar));
            }
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/workshops'), $namaFile);
            $data['gambar'] = 'uploads/workshops/' . $namaFile;
        }

        $workshop->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Data workshop berhasil diperbarui!');
    }

    // Hapus Data
    public function destroy($id)
    {
        $workshop = Workshop::findOrFail($id);

        if ($workshop->gambar && file_exists(public_path($workshop->gambar))) {
            unlink(public_path($workshop->gambar));
        }

        $workshop->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Data workshop berhasil dihapus!');
    }

    // 8. Export Laporan PDF
    public function exportPdf()
    {
        $workshops = Workshop::orderBy('tanggal', 'asc')->get();
        $pdf = Pdf::loadView('admin.pdf', compact('workshops'))->setPaper('a4', 'landscape');
        return $pdf->stream('laporan-data-workshop-it.pdf');
    }
}
