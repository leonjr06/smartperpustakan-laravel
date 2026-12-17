<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // READ: Halaman absensi dan tabel admin
    public function index()
    {
        $attendances = null;

        // Tabel data hanya ditampilkan jika admin sudah login
        if (auth()->check()) {
            $attendances = Attendance::orderBy('visit_date', 'desc')
                ->orderBy('check_in_time', 'desc')
                ->paginate(10);
        }

        return view('attendance.index', compact('attendances'));
    }

    // CREATE: Menyimpan absensi baru

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'identity_number' => 'nullable|string|max:100',
            'institution' => 'nullable|string|max:255',
            'purpose' => 'required|string|max:255',
        ]);

        $attendance = Attendance::create([
            'name' => $validated['name'],
            'identity_number' => $validated['identity_number'] ?? null,
            'institution' => $validated['institution'] ?? null,
            'purpose' => $validated['purpose'],
            'visit_date' => now()->toDateString(),
            'check_in_time' => now()->format('H:i:s'),
            'check_out_time' => null,
        ]);

        session()->put('current_attendance_id', $attendance->id);

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Absensi berhasil disimpan!');
    }


    public function checkout(Attendance $attendance)
    {
        // Pastikan pengunjung hanya dapat mengakhiri absensinya sendiri
        if (session('current_attendance_id') != $attendance->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengakhiri absensi ini.');
        }

        // Cegah pencatatan jam keluar lebih dari satu kali
        if ($attendance->check_out_time !== null) {
            return redirect()
                ->route('attendance.index')
                ->with('success', 'Jam keluar sudah tercatat sebelumnya.');
        }

        // Simpan jam keluar otomatis
        $attendance->update([
            'check_out_time' => now()->format('H:i:s'),
        ]);

        // Hapus ID absensi aktif dari session
        session()->forget('current_attendance_id');

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Jam keluar berhasil dicatat. Terima kasih telah berkunjung!');
    }


    // READ: Menampilkan riwayat absensi
    public function history()
    {
        $attendances = Attendance::orderBy('visit_date', 'desc')
            ->orderBy('check_in_time', 'desc')
            ->paginate(10);

        return view('attendance.history', compact('attendances'));
    }

    // READ: Detail satu absensi
    public function show(Attendance $attendance)
    {
        return view('attendance.show', compact('attendance'));
    }

    // UPDATE: Menampilkan formulir edit
    public function edit(Attendance $attendance)
    {
        return view('attendance.edit', compact('attendance'));
    }

    // UPDATE: Menyimpan perubahan data
    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'identity_number' => 'nullable|string|max:100',
            'institution' => 'nullable|string|max:255',
            'purpose' => 'required|string|max:255',
            'visit_date' => 'required|date',
            'check_in_time' => 'required',
        ]);

        $attendance->update($validated);

        return back()->with(
            'success',
            'Data absensi berhasil diperbarui!'
        );
    }

    // DELETE: Menghapus data absensi
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return back()->with(
            'success',
            'Data absensi berhasil dihapus!'
        );
    }
}
