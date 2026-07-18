<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;
use App\Models\Customer;
use App\Models\Pinjaman;

class FrontController extends Controller
{
    public function index()
    {
        $kendaraan = Kendaraan::latest()->get();
        return view('welcome', compact('kendaraan'));
    }

    public function storePinjam(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|max:16',
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ]);

        // Simpan customer jika belum ada
        $customer = Customer::firstOrCreate(
            [
                'nik' => $request->nik,
            ],
            [
                'nama' => $request->nama,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
            ]
        );

        $kendaraan = Kendaraan::findOrFail($request->kendaraan_id);

        Pinjaman::create([
            'customer_id' => $customer->id,
            'kendaraan_id' => $kendaraan->id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dipinjam',
        ]);

        // Update status kendaraan
        $kendaraan->update([
            'status' => 'dipinjam'
        ]);

        return redirect()
            ->route('front.index')
            ->with('success', 'Pinjaman berhasil disimpan.');
    }

    public function searchCustomer(Request $request)
    {
        $nik = $request->query('nik');

        if (!$nik) {
            return response()->json(['error' => 'NIK tidak boleh kosong'], 400);
        }

        $customer = Customer::where('nik', $nik)->first();

        if ($customer) {
            return response()->json([
                'nik' => $customer->nik,
                'nama' => $customer->nama,
                'no_hp' => $customer->no_hp,
                'alamat' => $customer->alamat,
            ]);
        } else {
            return response()->json(['error' => 'Customer tidak ditemukan'], 404);
        }
    }
}
