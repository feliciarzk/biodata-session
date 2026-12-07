<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Biodata</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 40px 20px;
        }

        .container {
            max-width: 450px;
            margin: auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #1e293b;
            text-align: center;
        }

        p {
            padding: 12px;
            background: #f8fafc;
            border-radius: 6px;
        }

        a {
            display: block;
            text-align: center;
            padding: 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Hasil Biodata</h1>

        <p><strong>Nama:</strong> {{ session('nama') }}</p>

        <p><strong>NIM:</strong> {{ session('nim') }}</p>

        <a href="{{ route('biodata.form') }}">Kembali</a>
    </div>
</body>
</html>