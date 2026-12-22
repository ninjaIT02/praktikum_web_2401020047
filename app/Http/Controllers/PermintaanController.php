<?php

namespace App\Http\Controllers;

use App\Helpers\KodeHelper;
use App\Models\Jadwal;
use App\Models\Permintaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermintaanController extends Controller
{
    /**
     * Daftar permintaan konsultasi sesuai peran user.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Cek peran di server: admin melihat semua permintaan, pemohon hanya melihat miliknya sendiri.
        if ($user->isAdmin()) {
            $permintaans = Permintaan::query()
                ->with(['user', 'jadwal'])
                ->orderByDesc('id')
                ->get();
            $jadwals = collect();
        } else {
            $permintaans = $user->permintaans()
                ->with(['user', 'jadwal'])
                ->orderByDesc('id')
                ->get();
            $jadwals = Jadwal::query()->orderBy('kode')->get();
        }

        return view('permintaan.index', compact('permintaans', 'jadwals'));
    }

    /**
     * Simpan permintaan konsultasi baru oleh pemohon.
     */
    public function store(Request $request): RedirectResponse
    {
        // Tolak di server jika admin mencoba membuat permintaan (khusus pemohon).
        if ($request->user()->isAdmin()) {
            abort(403, 'Admin tidak dapat membuat permintaan konsultasi.');
        }

        // Validasi di server agar jadwal harus ada di database dan catatan tidak kosong/melebihi 200 karakter.
        $validated = $request->validate([
            'jadwal_id' => ['required', 'integer', 'exists:jadwals,id'],
            'catatan' => ['required', 'string', 'max:200'],
        ]);

        // Tetapkan user_id, kode, dan status awal 'menunggu' di server agar tidak bisa dimanipulasi dari form.
        Permintaan::query()->create([
            'kode' => KodeHelper::generatePermintaanKode(),
            'user_id' => $request->user()->id,
            'jadwal_id' => $validated['jadwal_id'],
            'catatan' => $validated['catatan'],
            'status' => Permintaan::STATUS_MENUNGGU,
            'catatan_admin' => null,
        ]);

        return redirect()
            ->route('permintaan.index')
            ->with('status', 'Permintaan konsultasi berhasil dibuat.');
    }

    /**
     * Tampilkan detail permintaan konsultasi.
     */
    public function show(Request $request, Permintaan $permintaan): View
    {
        $user = $request->user();

        // Cek pemilik di server: pemohon lain dilarang melihat detail milik orang lain agar data tidak bocor.
        if (! $user->isAdmin() && $permintaan->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengakses permintaan ini.');
        }

        $permintaan->load(['user', 'jadwal']);

        return view('permintaan.show', compact('permintaan'));
    }

    /**
     * Batalkan permintaan milik sendiri yang masih berstatus menunggu.
     */
    public function destroy(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $user = $request->user();

        // Cek peran dan pemilik: hanya pemohon pemilik permintaan yang boleh membatalkan.
        if ($user->isAdmin() || $permintaan->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak membatalkan permintaan ini.');
        }

        // Larang pembatalan jika status sudah final (disetujui/ditolak) agar riwayat putusan terjaga.
        if (! $permintaan->isMenunggu()) {
            abort(403, 'Hanya permintaan berstatus menunggu yang dapat dibatalkan.');
        }

        $permintaan->delete();

        return redirect()
            ->route('permintaan.index')
            ->with('status', 'Permintaan berhasil dibatalkan.');
    }

    /**
     * Proses keputusan admin (disetujui/ditolak) pada permintaan menunggu.
     */
    public function putusan(Request $request, Permintaan $permintaan): RedirectResponse
    {
        // Cek peran admin di server agar pemohon tidak bisa menyetujui/menolak permintaan.
        if (! $request->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat memproses putusan.');
        }

        // Larang putusan ulang jika status sudah final (disetujui/ditolak) demi integritas keputusan.
        if (! $permintaan->isMenunggu()) {
            abort(403, 'Permintaan dengan status final tidak dapat diproses ulang.');
        }

        // Validasi pilihan aksi dan catatan_admin wajib diisi maksimal 200 karakter.
        $validated = $request->validate([
            'aksi' => ['required', 'in:disetujui,ditolak'],
            'catatan_admin' => ['required', 'string', 'max:200'],
        ]);

        $permintaan->update([
            'status' => $validated['aksi'],
            'catatan_admin' => $validated['catatan_admin'],
        ]);

        return redirect()
            ->route('permintaan.show', $permintaan)
            ->with('status', 'Putusan permintaan berhasil disimpan.');
    }
}
