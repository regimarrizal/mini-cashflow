<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $query = Transaksi::query();

        // Filter bulan
        if ($bulan) {
            $query->whereMonth('tanggal', $bulan);
        }

        // Filter tahun
        if ($tahun) {
            $query->whereYear('tanggal', $tahun);
        }

        // Data transaksi terbaru di atas
        $transaksi = $query
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // Total keseluruhan berdasarkan filter
        $totalMasuk = (clone $query)
            ->where('jenis', 'masuk')
            ->sum('nominal');

        $totalKeluar = (clone $query)
            ->where('jenis', 'keluar')
            ->sum('nominal');

        $saldoAkhir = $totalMasuk - $totalKeluar;

        return view('transaksi.index', compact(
            'transaksi',
            'totalMasuk',
            'totalKeluar',
            'saldoAkhir',
            'bulan',
            'tahun'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_transaksi' => [
                'required',
                'string',
                'max:100',
            ],

            'jenis' => [
                'required',
                'in:masuk,keluar',
            ],

            'nominal' => [
                'required',
                'integer',
                'min:1',
            ],

            'tanggal' => [
                'required',
                'date',
            ],
        ], [
            'nama_transaksi.required' => 'Nama transaksi wajib diisi.',
            'nama_transaksi.max' => 'Nama transaksi maksimal 100 karakter.',

            'jenis.required' => 'Jenis transaksi wajib dipilih.',
            'jenis.in' => 'Jenis transaksi tidak valid.',

            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.integer' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal harus lebih besar dari 0.',

            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
        ]);

        Transaksi::create($validated);

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}