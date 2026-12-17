<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Absensi | Smart Perpustakaan</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f5ef;
            color: #263b2e;
            padding: 30px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .06);
        }

        h1 {
            color: #24543a;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input,
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }

        button,
        .back {
            display: inline-block;
            padding: 13px 18px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button {
            background: #24543a;
            color: white;
        }

        .back {
            background: #eee;
            color: #333;
            margin-right: 8px;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Edit Data Absensi</h1>
        <p class="subtitle">Perbarui informasi pengunjung Ruang Baca.</p>

        <form action="{{ route('attendance.update', $attendance->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $attendance->name) }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nomor Identitas</label>
                <input type="text" name="identity_number"
                    value="{{ old('identity_number', $attendance->identity_number) }}">
                @error('identity_number')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Asal Instansi</label>
                <input type="text" name="institution" value="{{ old('institution', $attendance->institution) }}">
                @error('institution')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Tujuan Kunjungan *</label>
                <select name="purpose" required>
                    <option value="Membaca Buku" {{ old('purpose', $attendance->purpose) == 'Membaca Buku' ? 'selected' : '' }}>
                        Membaca Buku
                    </option>
                    <option value="Belajar" {{ old('purpose', $attendance->purpose) == 'Belajar' ? 'selected' : '' }}>
                        Belajar
                    </option>
                    <option value="Mengerjakan Tugas" {{ old('purpose', $attendance->purpose) == 'Mengerjakan Tugas' ? 'selected' : '' }}>
                        Mengerjakan Tugas
                    </option>
                    <option value="Penelitian" {{ old('purpose', $attendance->purpose) == 'Penelitian' ? 'selected' : '' }}>
                        Penelitian
                    </option>
                    <option value="Lainnya" {{ old('purpose', $attendance->purpose) == 'Lainnya' ? 'selected' : '' }}>
                        Lainnya
                    </option>
                </select>
                @error('purpose')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Kunjungan *</label>
                <input type="date" name="visit_date" value="{{ old('visit_date', $attendance->visit_date) }}" required>
                @error('visit_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Jam Masuk *</label>
                <input type="time" name="check_in_time" value="{{ old('check_in_time', $attendance->check_in_time) }}"
                    required>
                @error('check_in_time')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <a href="{{ route('attendance.history') }}" class="back">
                Kembali
            </a>

            <button type="submit">Simpan Perubahan</button>
        </form>

    </div>
</body>

</html>