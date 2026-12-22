@extends('layouts.app')

@section('content')
    {{-- Form pengajuan hanya ditampilkan untuk pemohon; otorisasi tetap dicek ulang di server --}}
    @if (! auth()->user()->isAdmin())
        <h2>Buat Permintaan Konsultasi Baru</h2>
        <form method="POST" action="{{ route('permintaan.store') }}">
            @csrf
            <div>
                <label for="jadwal_id">Jadwal Konsultasi:</label><br>
                <select id="jadwal_id" name="jadwal_id" required>
                    <option value="">-- Pilih Jadwal --</option>
                    @foreach ($jadwals as $jadwal)
                        <option value="{{ $jadwal->id }}" @selected(old('jadwal_id') == $jadwal->id)>
                            {{ $jadwal->kode }} - {{ $jadwal->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <br>
            <div>
                <label for="catatan">Catatan (maks. 200 karakter):</label><br>
                <textarea id="catatan" name="catatan" rows="3" cols="50" maxlength="200" required>{{ old('catatan') }}</textarea>
            </div>
            <br>
            <button type="submit">Kirim Permintaan</button>
        </form>
        <hr>
    @endif

    <h2>{{ auth()->user()->isAdmin() ? 'Dasbor Semua Permintaan Konsultasi' : 'Daftar Permintaan Saya' }}</h2>

    @if ($permintaans->isEmpty())
        <p>Belum ada permintaan konsultasi.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Kode</th>
                    @if (auth()->user()->isAdmin())
                        <th>Pemohon</th>
                    @endif
                    <th>Jadwal</th>
                    <th>Catatan</th>
                    <th>Status</th>
                    <th>Catatan Admin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($permintaans as $item)
                    <tr>
                        <td>{{ $item->kode }}</td>
                        @if (auth()->user()->isAdmin())
                            <td>{{ $item->user->name }}</td>
                        @endif
                        <td>{{ $item->jadwal->kode }} - {{ $item->jadwal->nama }}</td>
                        {{-- Gunakan {{ }} agar tag HTML pada catatan di-escape sebagai teks aman --}}
                        <td>{{ $item->catatan }}</td>
                        <td>{{ $item->status }}</td>
                        <td>{{ $item->catatan_admin ?? '-' }}</td>
                        <td>
                            <a href="{{ route('permintaan.show', $item) }}">Detail</a>

                            @if (! auth()->user()->isAdmin() && $item->isMenunggu())
                                <form method="POST" action="{{ route('permintaan.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
