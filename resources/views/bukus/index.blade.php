<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>
    <style>
        :root {
            --bg: #eef6f2;
            --panel: #ffffff;
            --line: #d7e5dd;
            --text: #1f3128;
            --muted: #60756a;
            --primary: #2d8f67;
            --primary-dark: #226e4f;
            --warning: #d2872c;
            --danger: #c74949;
            --secondary: #6c7d75;
            --success-bg: #e8f8ee;
            --success-text: #1f7a44;
            --error-bg: #fdeaea;
            --error-text: #a12626;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            background:
                linear-gradient(135deg, rgba(45, 143, 103, 0.08), transparent 30%),
                linear-gradient(315deg, rgba(210, 135, 44, 0.08), transparent 25%),
                var(--bg);
            color: var(--text);
        }

        .container {
            max-width: 980px;
            margin: 0 auto;
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 16px 36px rgba(31, 49, 40, 0.1);
        }

        .hero {
            padding: 22px;
            background: linear-gradient(135deg, #f5fbf8, #fff8ef);
            border-bottom: 1px solid var(--line);
        }

        .hero h1 {
            margin: 0;
            font-size: 30px;
        }

        .hero p {
            margin: 8px 0 0;
            color: var(--muted);
        }

        .content {
            padding: 20px;
        }

        .alert {
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 14px;
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .alert-error {
            background: var(--error-bg);
            color: var(--error-text);
        }

        .card {
            background: #fcfffd;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 18px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        label {
            font-size: 13px;
            color: #45574e;
        }

        input {
            border: 1px solid #c9dbd0;
            border-radius: 9px;
            padding: 10px;
            font-size: 14px;
            color: var(--text);
            background: #fff;
        }

        .actions {
            margin-top: 12px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        button,
        .btn-link {
            border: none;
            border-radius: 9px;
            padding: 9px 14px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: var(--secondary);
        }

        .btn-warning {
            background: var(--warning);
        }

        .btn-danger {
            background: var(--danger);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid var(--line);
            border-radius: 14px;
            overflow: hidden;
            background: #fff;
        }

        th,
        td {
            padding: 11px 10px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }

        th {
            background: #f5fbf8;
            font-size: 13px;
        }

        .row-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .inline-form {
            display: inline-flex;
            margin: 0;
        }

        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .row-actions {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero">
            <h1>CRUD Daftar Buku</h1>
            <p>Latihan praktikum sederhana untuk menyimpan koleksi buku bacaan.</p>
        </div>

        <div class="content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <form method="POST" action="{{ $editBuku ? route('bukus.update', $editBuku) : route('bukus.store') }}">
                    @csrf
                    @if ($editBuku)
                        @method('PUT')
                    @endif

                    <div class="grid">
                        <div class="field">
                            <label for="judul">Judul Buku</label>
                            <input type="text" id="judul" name="judul" value="{{ old('judul', $editBuku->judul ?? '') }}" required>
                        </div>

                        <div class="field">
                            <label for="penulis">Penulis</label>
                            <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $editBuku->penulis ?? '') }}" required>
                        </div>

                        <div class="field">
                            <label for="kategori">Kategori</label>
                            <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $editBuku->kategori ?? '') }}" placeholder="Novel, Teknologi, Sejarah" required>
                        </div>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn-primary">{{ $editBuku ? 'Update' : 'Simpan' }}</button>
                        @if ($editBuku)
                            <a href="{{ route('bukus.index') }}" class="btn-link btn-secondary">Batal</a>
                        @endif
                    </div>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bukus as $buku)
                        <tr>
                            <td>{{ $buku->judul }}</td>
                            <td>{{ $buku->penulis }}</td>
                            <td>{{ $buku->kategori }}</td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ route('bukus.index', ['edit' => $buku->id]) }}" class="btn-link btn-warning">Edit</a>
                                    <form action="{{ route('bukus.destroy', $buku) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin hapus data buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada data buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>