<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Konsultasi Laboratorium - Paket D</title>
</head>
<body>
    <h1>Pendaftaran Konsultasi Laboratorium (Paket D)</h1>

    @auth
        <p>
            Login sebagai: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})
            | <a href="{{ route('permintaan.index') }}">Daftar Permintaan</a>
        </p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
        <hr>
    @endauth

    @if (session('status'))
        <p><strong>Info:</strong> {{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</body>
</html>
