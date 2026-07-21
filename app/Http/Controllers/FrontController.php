<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;
use App\Models\Customer;
use App\Models\Pinjaman;
use Illuminate\Support\Facades\Auth;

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
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ]);

        $customer = Auth::guard('customer')->user();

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
}
