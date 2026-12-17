<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absensi | Smart Perpustakaan</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        /* Navigasi halaman */
        .history-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .history-nav-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        /* Pagination khusus */
        .pagination-custom {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }

        .pagination-numbers {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .pagination-link,
        .pagination-active,
        .pagination-disabled {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border-radius: 8px;
            font-size: 13px;
            text-decoration: none;
            box-sizing: border-box;
        }

        .pagination-link {
            background: #eaf2ec;
            color: #17452f;
            transition: 0.2s;
        }

        .pagination-link:hover {
            background: #17452f;
            color: #ffffff;
        }

        .pagination-active {
            background: #17452f;
            color: #ffffff;
            font-weight: 700;
        }

        .pagination-disabled {
            background: #f1f3f1;
            color: #a0aaa2;
            cursor: not-allowed;
        }

        .history-status {
            color: #718078;
            font-size: 12px;
        }

        .history-table td {
            vertical-align: middle;
        }

        @media (max-width: 600px) {
            .history-nav {
                align-items: flex-start;
            }

            .history-nav-actions {
                width: 100%;
            }

            .pagination-custom {
                gap: 6px;
            }

            .pagination-link,
            .pagination-active,
            .pagination-disabled {
                min-width: 34px;
                height: 34px;
                padding: 0 9px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <div class="page">

        <!-- NAVIGASI -->
        <header class="history-nav">

            <div class="brand">
                <img src="{{ asset('images/smartlogo.jpg') }}" alt="Smart Inovasi">
            </div>

            <div class="history-nav-actions">

                <a href="{{ route('admin.dashboard') }}" class="btn btn-light">
                    Dashboard
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        Logout
                    </button>
                </form>

            </div>

        </header>

        <!-- KONTEN RIWAYAT -->
        <div class="card">

            <!-- HEADER -->
            <div class="section-heading">

                <div>
                    <h2>Riwayat Absensi Pengunjung</h2>
                    <p class="subtitle">
                        Kelola dan pantau data kunjungan perpustakaan
                    </p>
                </div>

                <div class="count">
                    Total: {{ $attendances->total() }} pengunjung
                </div>

            </div>

            <!-- NOTIFIKASI -->
            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="error-notification">
                    {{ session('error') }}
                </div>
            @endif

            <!-- TABEL DATA -->
            <div class="table-wrapper">

                <table class="history-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Nomor Identitas</th>
                            <th>Asal Instansi</th>
                            <th>Tujuan</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($attendances as $attendance)

                            <tr>

                                <td>
                                    {{ $attendances->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $attendance->name }}
                                </td>

                                <td>
                                    {{ $attendance->identity_number ?? '-' }}
                                </td>

                                <td>
                                    {{ $attendance->institution ?? '-' }}
                                </td>

                                <td>
                                    {{ $attendance->purpose }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($attendance->visit_date)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $attendance->check_in_time ?? '-' }}
                                </td>

                                <td>
                                    @if ($attendance->check_out_time)
                                        {{ $attendance->check_out_time }}
                                    @else
                                        <span class="history-status">
                                            Belum keluar
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('attendance.edit', $attendance->id) }}" class="btn btn-light">
                                            Edit
                                        </a>

                                        <form action="{{ route('attendance.destroy', $attendance->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data absensi ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="empty">
                                    Belum ada data absensi pengunjung.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- INFORMASI JUMLAH DATA -->
            @if ($attendances->total() > 0)
                <div class="history-status" style="margin-top: 15px;">
                    Menampilkan {{ $attendances->firstItem() }}
                    sampai {{ $attendances->lastItem() }}
                    dari {{ $attendances->total() }} data pengunjung.
                </div>
            @endif

            <!-- PAGINATION TANPA IKON SVG -->
            @if ($attendances->hasPages())

                <div class="pagination-custom">

                    @if ($attendances->onFirstPage())

                        <span class="pagination-disabled">
                            Sebelumnya
                        </span>

                    @else

                        <a href="{{ $attendances->previousPageUrl() }}" class="pagination-link">
                            Sebelumnya
                        </a>

                    @endif

                    <div class="pagination-numbers">

                        @foreach ($attendances->getUrlRange(1, $attendances->lastPage()) as $page => $url)

                            @if ($page == $attendances->currentPage())

                                <span class="pagination-active">
                                    {{ $page }}
                                </span>

                            @else

                                <a href="{{ $url }}" class="pagination-link">
                                    {{ $page }}
                                </a>

                            @endif

                        @endforeach

                    </div>

                    @if ($attendances->hasMorePages())

                        <a href="{{ $attendances->nextPageUrl() }}" class="pagination-link">
                            Berikutnya
                        </a>

                    @else

                        <span class="pagination-disabled">
                            Berikutnya
                        </span>

                    @endif

                </div>

            @endif

        </div>

        <!-- FOOTER -->
        <footer class="footer">
            © {{ date('Y') }} Smart Perpustakaan. Sistem Absensi Pengunjung.
            <br>
            Smart Inovasi
        </footer>

    </div>

</body>

</html>