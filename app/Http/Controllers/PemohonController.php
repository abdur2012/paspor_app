<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemohon;

class PemohonController extends Controller
{
    public function index()
    {
        $pemohons = Pemohon::orderBy('created_at','desc')->paginate(15);
        return view('pemohon.index', compact('pemohons'));
    }

    public function create()
    {
        return view('pemohon.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_pemohonan' => 'required|unique:pemohons,nomor_pemohonan',
            'nik' => 'required',
            'nama_lengkap' => 'required',
            'tempat_lahir' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'provinsi' => 'nullable',
            'kota_kabupaten' => 'nullable',
            'kecamatan' => 'nullable',
            'alamat' => 'nullable',
            'agama' => 'nullable',
            'status_perkawinan' => 'nullable',
            'pekerjaan' => 'nullable',
            'nama_ibu_kandung' => 'nullable',
            'nomor_telepon' => 'nullable',
            'email' => 'nullable|email',
        ]);

        Pemohon::create($data);

        return redirect()->route('pemohon.index')->with('success','Data pemohon berhasil ditambahkan.');
    }

    public function edit(Pemohon $pemohon)
    {
        return view('pemohon.edit', compact('pemohon'));
    }

    public function update(Request $request, Pemohon $pemohon)
    {
        $data = $request->validate([
            'nomor_pemohonan' => 'required|unique:pemohons,nomor_pemohonan,' . $pemohon->id,
            'nik' => 'required',
            'nama_lengkap' => 'required',
            'tempat_lahir' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'provinsi' => 'nullable',
            'kota_kabupaten' => 'nullable',
            'kecamatan' => 'nullable',
            'alamat' => 'nullable',
            'agama' => 'nullable',
            'status_perkawinan' => 'nullable',
            'pekerjaan' => 'nullable',
            'nama_ibu_kandung' => 'nullable',
            'nomor_telepon' => 'nullable',
            'email' => 'nullable|email',
        ]);

        $pemohon->update($data);

        return redirect()->route('pemohon.index')->with('success','Data pemohon berhasil diperbarui.');
    }

    public function destroy(Pemohon $pemohon)
    {
        $pemohon->delete();
        return redirect()->route('pemohon.index')->with('success','Data pemohon berhasil dihapus.');
    }
}
