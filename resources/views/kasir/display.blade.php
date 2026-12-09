<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="30">
    <title>Display Antrean Kasir · Rekam Medis</title>
    <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}">
    <style>
        * { box-sizing: border-box }
        body { margin: 0; padding: clamp(20px, 4vw, 72px); background: #f5f6f8; color: #111827; font-family: Inter, system-ui, sans-serif }
        header { margin-bottom: 2rem; color: #393b70; font-weight: 600 }
        h1 { font-size: clamp(2rem, 4vw, 4rem); margin: 0 0 .25em }
        p { margin: 0; color: #64748b; font-size: clamp(1rem, 2vw, 1.5rem) }
        ol { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); gap: 1rem; list-style: none; padding: 0; margin-top: 2rem }
        li { border: 1px solid #e5e7eb; border-radius: 16px; padding: 1.5rem; background: white; color: #393b70; font-size: clamp(2rem, 4vw, 4rem); font-weight: 700; text-align: center }
        li:first-child { background: #393b70; color: white }
    </style>
</head>
<body>
    <header>Rekam Medis</header>
    <main>
        <h1>Antrean Kasir</h1>
        @if($nomor->isEmpty())
            <p>Belum ada antrean pembayaran.</p>
        @else
            <p>Nomor antrean yang menunggu pembayaran</p>
            <ol>
                @foreach($nomor as $id)
                    <li>K{{ str_pad($id, 3, '0', STR_PAD_LEFT) }}</li>
                @endforeach
            </ol>
        @endif
    </main>
</body>
</html>
