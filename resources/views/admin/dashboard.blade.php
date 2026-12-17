<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Smart Perpustakaan</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <div class="page dashboard-page">

        <!-- HEADER ADMIN -->
        <header class="topbar">

            <div class="brand">
                <img src="{{ asset('images/smartlogo.jpg') }}" alt="Smart Inovasi">
            </div>

            <div class="dashboard-user">
                <span>Administrator</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        Logout
                    </button>
                </form>
            </div>

        </header>

        <!-- NAVIGASI DASHBOARD -->
        <nav class="dashboard-nav">

            <a href="{{ route('admin.dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="{{ route('attendance.history') }}">
                Riwayat
            </a>

        </nav>

        <!-- JUDUL DASHBOARD -->
        <section class="dashboard-heading">

            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang di sistem Smart Perpustakaan.</p>
            </div>

            <div class="dashboard-date">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>

        </section>

        <!-- STATISTIK PENGUNJUNG -->
        <section class="stat-grid">

            <div class="stat-card">
                <div class="stat-icon">👥</div>

                <div>
                    <p>Total Pengunjung</p>
                    <h2>{{ number_format($totalVisitors) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📅</div>

                <div>
                    <p>Hari Ini</p>
                    <h2>{{ number_format($todayVisitors) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📊</div>

                <div>
                    <p>7 Hari Terakhir</p>
                    <h2>{{ number_format($weeklyVisitors) }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📈</div>

                <div>
                    <p>Bulan Ini</p>
                    <h2>{{ number_format($monthlyVisitors) }}</h2>
                </div>
            </div>

        </section>

        <!-- GRAFIK STATISTIK -->
        <section class="chart-grid">

            <!-- GRAFIK MINGGUAN -->
            <div class="dashboard-card">

                <div class="card-heading">
                    <h3>Statistik Mingguan</h3>
                    <span>7 hari terakhir</span>
                </div>

                <div class="chart-container">
                    <canvas id="weeklyChart"></canvas>
                </div>

            </div>

            <!-- GRAFIK BULANAN -->
            <div class="dashboard-card">

                <div class="card-heading">
                    <h3>Statistik Bulanan</h3>
                    <span>
                        Bulan {{ now()->translatedFormat('F Y') }}
                    </span>
                </div>

                <div class="chart-container">
                    <canvas id="monthlyChart"></canvas>
                </div>

            </div>

        </section>

        <!-- TABEL PENGUNJUNG TERBARU -->
        <section class="dashboard-card latest-card">

            <div class="card-heading">

                <div>
                    <h3>Pengunjung Terbaru</h3>
                    <p>Daftar lima kunjungan terakhir</p>
                </div>

                <a href="{{ route('attendance.history') }}" class="view-all">
                    Lihat Semua
                </a>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengunjung</th>
                            <th>Nomor Identitas</th>
                            <th>Keperluan</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($latestVisitors as $visitor)

                                            <tr>

                                                <td>{{ $loop->iteration }}</td>

                                                <td>{{ $visitor->name }}</td>

                                                <td>
                                                    {{ $visitor->identity_number ?? '-' }}
                                                </td>

                                                <td>{{ $visitor->purpose }}</td>

                                                <td>
                                                    {{ \Carbon\Carbon::parse($visitor->visit_date)->format('d M Y') }}
                                                </td>

                                                <td>
                                                    {{ $visitor->check_in_time
                            ? \Carbon\Carbon::parse($visitor->check_in_time)->format('H:i')
                            : '-' }}
                                                </td>

                                                <td>
                                                    @if ($visitor->check_out_time)
                                                        {{ \Carbon\Carbon::parse($visitor->check_out_time)->format('H:i') }}
                                                    @else
                                                        <span class="status-pending">
                                                            Belum keluar
                                                        </span>
                                                    @endif
                                                </td>

                                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty-data">
                                    Belum ada data pengunjung.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="footer">

            © {{ date('Y') }} Smart Perpustakaan.
            Sistem Absensi Pengunjung.

            <br>

            Smart Inovasi

        </footer>

    </div>

    <!-- SCRIPT GRAFIK -->
    <script>

        // Data grafik dari DashboardController
        const weeklyLabels = @json($weeklyLabels);
        const weeklyData = @json($weeklyData);

        const monthlyLabels = @json($monthlyLabels);
        const monthlyData = @json($monthlyData);


        // =================================
        // GRAFIK MINGGUAN
        // =================================

        new Chart(document.getElementById('weeklyChart'), {

            type: 'bar',

            data: {
                labels: weeklyLabels,

                datasets: [{
                    label: 'Jumlah Pengunjung',
                    data: weeklyData,
                    backgroundColor: '#17452F',
                    borderRadius: 6,
                    maxBarThickness: 55
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        }
                    }
                }
            }

        });


        // =================================
        // GRAFIK BULANAN
        // =================================

        new Chart(document.getElementById('monthlyChart'), {

            type: 'line',

            data: {
                labels: monthlyLabels,

                datasets: [{
                    label: 'Jumlah Pengunjung',
                    data: monthlyData,
                    borderColor: '#17452F',
                    backgroundColor: 'rgba(23, 69, 47, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointBackgroundColor: '#17452F'
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        }
                    }
                }
            }

        });

    </script>

</body>

</html>