<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Produk;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    public function index()
    {
        $bookings = Booking::with('produk')->latest()->get();
        return view('admin.booking.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required',
            'total_harga' => 'required'
        ]);

        $booking = Booking::create([
            'user_id' => auth()->id() ?? 1, 
            'produk_id' => $request->produk_id,
            'id_booking' => 'TRF-' . date('YmdHis'), 
            'tgl_booking' => date('Y-m-d'), 
            'total_bayar' => $request->total_harga,
            'status_pesanan' => 'completed', // Sesuai ENUM di DB l
        ]);

        // Modifikasi Baju: Ubah status dari 'ready' jadi 'sold'
        Produk::where('id', $request->produk_id)->update(['status' => 'sold']);

        return redirect()->route('booking.index')->with('success', 'Transaksi Berhasil Masuk!');
    }

    public function hapusBooking($id)
    {
        $booking = Booking::findOrFail($id);

        Produk::where('id', $booking->produk_id)->update(['status' => 'ready']);

        $booking->delete();
        return redirect()->back()->with('success', 'Data booking/transaksi berhasil dihapus.');
    }

    public function cetakBukti($id)
    {
        $booking = Booking::with(['produk'])->findOrFail($id);
        return view('admin.booking.cetak', compact('booking'));
    }

    public function laporan()
    {
        $laporan = Booking::with('produk')
            ->where('status_pesanan', 'completed')
            ->get();

        $total_pendapatan = $laporan->sum('total_bayar');

        return view('admin.laporan.index', compact('laporan', 'total_pendapatan'));
    }
}
