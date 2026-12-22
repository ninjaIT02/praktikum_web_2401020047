@extends('layouts.app')

@section('content')
    <h2>Detail Permintaan {{ $permintaan->kode }}</h2>

    <ul>
        <li><strong>Kode:</strong> {{ $permintaan->kode }}</li>
        <li><strong>Pemohon:</strong> {{ $permintaan->user->name }}</li>
        <li><strong>Jadwal:</strong> {{ $permintaan->jadwal->kode }} - {{ $permintaan->jadwal->nama }}</li>
        <li><strong>Catatan Pemohon:</strong> {{ $permintaan->catatan }}</li>
        <li><strong>Status:</strong> {{ $permintaan->status }}</li>
        <li><strong>Catatan Admin:</strong> {{ $permintaan->catatan_admin ?? '-' }}</li>
    </ul>

    @if (auth()->user()->isAdmin())
        {{-- Form putusan hanya muncul saat status masih menunggu; status final dilarang diproses ulang --}}
        @if ($permintaan->isMenunggu())
            <h3>Putusan Admin</h3>
            <form method="POST" action="{{ route('permintaan.putusan', $permintaan) }}">
                @csrf
                <div>
                    <label>Keputusan:</label><br>
                    <label>
                        <input type="radio" name="aksi" value="disetujui" required @checked(old('aksi') === 'disetujui')>
                        Setujui (disetujui)
                    </label>
                    <label>
                        <input type="radio" name="aksi" value="ditolak" required @checked(old('aksi') === 'ditolak')>
                        Tolak (ditolak)
                    </label>
                </div>
                <br>
                <div>
                    <label for="catatan_admin">Catatan Admin (maks. 200 karakter):</label><br>
                    <textarea id="catatan_admin" name="catatan_admin" rows="3" cols="50" maxlength="200" required>{{ old('catatan_admin') }}</textarea>
                </div>
                <br>
                <button type="submit">Simpan Putusan</button>
            </form>
        @else
            <p><em>Status permintaan sudah final ({{ $permintaan->status }}) dan tidak dapat diproses ulang.</em></p>
        @endif
    @else
        @if ($permintaan->isMenunggu())
            <form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Batalkan Permintaan</button>
            </form>
        @endif
    @endif

    <p><a href="{{ route('permintaan.index') }}">Kembali ke Daftar</a></p>
@endsection
