<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::today()->subDays(6);
        $startOfMonth = Carbon::today()->startOfMonth();

        // Statistik utama
        $totalVisitors = Attendance::count();

        $todayVisitors = Attendance::whereDate(
            'visit_date',
            $today
        )->count();

        $weeklyVisitors = Attendance::whereBetween(
            'visit_date',
            [$startOfWeek, $today]
        )->count();

        $monthlyVisitors = Attendance::whereMonth(
            'visit_date',
            $today->month
        )->whereYear(
                'visit_date',
                $today->year
            )->count();

        // Grafik kunjungan mingguan (7 hari terakhir)
        $weeklyLabels = [];
        $weeklyData = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);

            $weeklyLabels[] = $date->format('d M');

            $weeklyData[] = Attendance::whereDate(
                'visit_date',
                $date
            )->count();
        }

        // Grafik kunjungan bulanan
        $monthlyLabels = [];
        $monthlyData = [];

        $daysInMonth = $today->daysInMonth;

        for ($i = 1; $i <= $daysInMonth; $i++) {
            $date = $today->copy()->startOfMonth()->addDays($i - 1);

            $monthlyLabels[] = $i;

            $monthlyData[] = Attendance::whereDate(
                'visit_date',
                $date
            )->count();
        }

        // Lima pengunjung terbaru
        // Mengambil jam masuk dan jam keluar
        $latestVisitors = Attendance::select(
            'id',
            'name',
            'identity_number',
            'institution',
            'purpose',
            'visit_date',
            'check_in_time',
            'check_out_time'
        )
            ->orderByDesc('visit_date')
            ->orderByDesc('check_in_time')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalVisitors',
            'todayVisitors',
            'weeklyVisitors',
            'monthlyVisitors',
            'weeklyLabels',
            'weeklyData',
            'monthlyLabels',
            'monthlyData',
            'latestVisitors'
        ));
    }
}
