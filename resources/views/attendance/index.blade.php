<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Pengunjung | Smart Perpustakaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="page">

        <!-- NAVIGASI -->
        <div class="topbar">
            <div class="brand">
                <img src="{{ asset('images/smartlogo.jpg') }}" alt="Smart Inovasi">
            </div>

            <div class="topbar-actions">
                @auth

                    </form>
                @endauth
            </div>
        </div>

        <!-- FORM ABSENSI -->
        <div class="card">

            <div class="header">
                <div class="logo">
                    <img src="{{ asset('images/smartlogo.jpg') }}" alt="Smart Inovasi">
                </div>

                <h1>Smart Perpustakaan</h1>
                <p class="subtitle">Sistem Absensi Pengunjung Perpustakaan</p>
            </div>

            <!-- TANGGAL DAN WAKTU -->
            <div class="date">
                Tanggal dan waktu:
                <strong id="clock">Memuat...</strong>
            </div>

            <!-- NOTIFIKASI BERHASIL -->
            @if (session('success'))
                <div class="success-notification">
                    <div class="success-icon">✓</div>

                    <div class="success-content">
                        <strong>Absensi Berhasil!</strong>
                        <p>{{ session('success') }}</p>
                        <small>
                            Terima kasih telah berkunjung ke Smart Perpustakaan.
                        </small>
                    </div>
                </div>
            @endif

            <!-- NOTIFIKASI VALIDASI -->
            @if ($errors->any())
                <div class="error-notification">
                    <strong>Absensi belum berhasil disimpan.</strong>
                    <p>Silakan periksa kembali data yang kamu masukkan.</p>
                </div>
            @endif

            <!-- FORM JAM KELUAR -->
            @if (session('current_attendance_id'))
                <div class="checkout-box">
                    <h3>Sudah Selesai Berkunjung?</h3>

                    <p>
                        Tekan tombol di bawah untuk mencatat waktu keluar perpustakaan.
                    </p>

                    <form action="{{ route('attendance.checkout', session('current_attendance_id')) }}" method="POST"
                        id="checkoutForm">

                        @csrf

                        <button type="submit" class="checkout-btn" id="checkoutButton">
                            SELESAI BERKUNJUNG
                        </button>
                    </form>
                </div>
            @endif

            <!-- FORM INPUT PENGUNJUNG -->
            <form action="{{ route('attendance.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Lengkap *</label>

                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap"
                        required>

                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>NIM / NIS / Nomor Identitas</label>

                    <input type="text" name="identity_number" value="{{ old('identity_number') }}"
                        placeholder="Masukkan nomor identitas">

                    @error('identity_number')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Asal Sekolah / Kampus / Instansi</label>

                    <input type="text" name="institution" value="{{ old('institution') }}"
                        placeholder="Contoh: Universitas ...">

                    @error('institution')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tujuan Kunjungan *</label>

                    <select name="purpose" required>
                        <option value="">-- Pilih tujuan kunjungan --</option>

                        <option value="Membaca Buku" {{ old('purpose') == 'Membaca Buku' ? 'selected' : '' }}>
                            Membaca Buku
                        </option>

                        <option value="Belajar" {{ old('purpose') == 'Belajar' ? 'selected' : '' }}>
                            Belajar
                        </option>

                        <option value="Mengerjakan Tugas" {{ old('purpose') == 'Mengerjakan Tugas' ? 'selected' : '' }}>
                            Mengerjakan Tugas
                        </option>

                        <option value="Penelitian" {{ old('purpose') == 'Penelitian' ? 'selected' : '' }}>
                            Penelitian
                        </option>

                        <option value="Lainnya" {{ old('purpose') == 'Lainnya' ? 'selected' : '' }}>
                            Lainnya
                        </option>
                    </select>

                    @error('purpose')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">
                    SIMPAN ABSENSI
                </button>
            </form>

        </div>
        <!-- FOOTER -->
        <div class="footer">
            © {{ date('Y') }} Smart Perpustakaan. Sistem Absensi Pengunjung.
        </div>

    </div>

    <!-- JAM OTOMATIS -->
    <script>
        function updateClock() {
            const clock = document.getElementById('clock');

            if (!clock) return;

            const now = new Date();

            clock.textContent = now.toLocaleString('id-ID', {
                dateStyle: 'full',
                timeStyle: 'medium'
            });
        }

        updateClock();
        setInterval(updateClock, 1000);
    </script>

    <!-- SUARA NOTIFIKASI JAM KELUAR -->
    <script>
        const checkoutForm = document.getElementById('checkoutForm');

        if (checkoutForm) {
            checkoutForm.addEventListener('submit', async function (event) {

                event.preventDefault();

                const yakin = confirm(
                    'Apakah Anda yakin ingin mencatat jam keluar sekarang?'
                );

                if (!yakin) {
                    return;
                }

                const button = document.getElementById('checkoutButton');

                if (button) {
                    button.disabled = true;
                    button.textContent = 'MEMPROSES...';
                }

                try {
                    const AudioContextClass =
                        window.AudioContext || window.webkitAudioContext;

                    if (AudioContextClass) {
                        const audioContext = new AudioContextClass();

                        await audioContext.resume();

                        function playBeep(frequency, delay, duration) {
                            const oscillator = audioContext.createOscillator();
                            const gain = audioContext.createGain();

                            oscillator.type = 'sine';
                            oscillator.frequency.value = frequency;

                            const startTime = audioContext.currentTime + delay;

                            gain.gain.setValueAtTime(0.2, startTime);
                            gain.gain.exponentialRampToValueAtTime(
                                0.001,
                                startTime + duration
                            );

                            oscillator.connect(gain);
                            gain.connect(audioContext.destination);

                            oscillator.start(startTime);
                            oscillator.stop(startTime + duration);
                        }

                        const now = audioContext.currentTime;

                        playBeep(880, 0, 0.15);
                        playBeep(1175, 0.2, 0.2);

                        await new Promise(resolve => setTimeout(resolve, 500));

                        await audioContext.close();
                    }

                } catch (error) {
                    console.error('Suara notifikasi tidak dapat diputar:', error);

                } finally {
                    // Tetap kirim data jam keluar ke Laravel
                    checkoutForm.submit();
                }

            });
        }
    </script>

</body>

</html>