<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Schedule;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Menampilkan halaman Dashboard Utama & Daftar Siswa
     */
    public function index()
    {
        if (!session()->has('user_logged_in')) {
            return redirect()->route('login');
        }

        $students = Student::orderBy('id', 'desc')->get();
        return view('admin.dashboard', compact('students'));
    }

    /**
     * Menyimpan satu siswa baru & mengarahkan kembali untuk generate QR
     */
    public function storeStudent(Request $request)
    {
        if (!session()->has('user_logged_in')) {
            return redirect()->route('login');
        }

        $request->validate([
            'nama'   => 'required|string|max:255',
            'kelas'  => 'required|string|max:20',
            'ekskul' => 'required|string|max:100',
        ]);

        Student::create([
            'nama'   => trim($request->nama),
            'kelas'  => trim($request->kelas),
            'ekskul' => trim($request->ekskul),
        ]);

        return redirect()->back()->with('success', 'Data siswa berhasil ditambahkan dan Kartu QR siap digunakan!');
    }

    /**
     * Menyimpan banyak siswa sekaligus dari hasil Copy-Paste Excel (Khusus Pelatih/Pembina)
     */
    public function bulkStore(Request $request)
    {
        if (!session()->has('user_logged_in')) {
            return redirect()->route('login');
        }

        $request->validate([
            'ekskul'    => 'required|string|max:100',
            'bulk_data' => 'required|string',
        ]);

        $lines = preg_split('/\r\n|\r|\n/', trim($request->bulk_data));
        $insertedCount = 0;

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            // Memisahkan kolom hasil copy-paste Excel (Tab) atau pemisah koma/titik koma
            $parts = preg_split('/\t|,|;/', $line);
            $nama  = trim($parts[0] ?? '');
            $kelas = trim($parts[1] ?? '-');

            // Lewati baris header jika pelatih ikut menyalin judul kolom Excel
            if (in_array(strtolower($nama), ['nama', 'nama siswa', 'nama lengkap', 'no'])) {
                continue;
            }

            if ($nama !== '') {
                Student::create([
                    'nama'   => $nama,
                    'kelas'  => $kelas !== '' ? $kelas : '-',
                    'ekskul' => trim($request->ekskul),
                ]);
                $insertedCount++;
            }
        }

        if ($insertedCount === 0) {
            return redirect()->back()->with('error', 'Tidak ada data siswa yang valid untuk disimpan. Pastikan format kolom Nama dan Kelas sesuai.');
        }

        return redirect()->back()->with('success', "Berhasil menambahkan {$insertedCount} siswa sekaligus beserta Kartu QR-nya!");
    }

    /**
     * Menampilkan halaman Edit Siswa
     */
    public function editStudent(int|string $id)
    {
        if (!session()->has('user_logged_in')) {
            return redirect()->route('login');
        }

        $student = Student::findOrFail($id);
        return view('admin.edit-student', compact('student'));
    }

    /**
     * Memperbarui data siswa
     */
    public function updateStudent(Request $request, int|string $id)
    {
        if (!session()->has('user_logged_in')) {
            return redirect()->route('login');
        }

        $request->validate([
            'nama'   => 'required|string|max:255',
            'kelas'  => 'required|string|max:20',
            'ekskul' => 'required|string|max:100',
        ]);

        $student = Student::findOrFail($id);
        $student->update([
            'nama'   => trim($request->nama),
            'kelas'  => trim($request->kelas),
            'ekskul' => trim($request->ekskul),
        ]);

        return redirect()->route('dashboard')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Menghapus data siswa beserta riwayat absensinya
     */
    public function destroyStudent(int|string $id)
    {
        if (!session()->has('user_logged_in')) {
            return redirect()->route('login');
        }

        $student = Student::find($id);
        if ($student) {
            Attendance::where('student_id', $student->id)->delete();
            $student->delete();
            return redirect()->back()->with('success', 'Data siswa dan riwayat absensinya berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Data siswa tidak ditemukan.');
    }

    /**
     * Menampilkan halaman Scanner QR Code & Absen Manual
     */
    public function scanPage()
    {
        if (!session()->has('user_logged_in')) {
            return redirect()->route('login');
        }

        $students = Student::orderBy('nama', 'asc')->get();
        return view('attendance.scan', compact('students'));
    }

    /**
     * Helper untuk menyesuaikan kolom tabel attendances secara otomatis (aman dari perbedaan nama kolom)
     */
    private function buildAttendancePayload(Student $student, string $today, string $keterangan): array
    {
        $payload = [
            'student_id' => $student->id,
            'tanggal'    => $today,
            'status'     => 'Hadir',
        ];

        if (Schema::hasColumn('attendances', 'schedule_id')) {
            $schedule = Schedule::firstOrCreate(
                ['nama_ekskul' => $student->ekskul],
                [
                    'hari'        => Carbon::now()->locale('id')->isoFormat('dddd'),
                    'jam_mulai'   => '13:00:00',
                    'jam_selesai' => '15:00:00',
                ]
            );
            $payload['schedule_id'] = $schedule->id;
        }

        $nowTime = Carbon::now()->format('H:i:s');

        if (Schema::hasColumn('attendances', 'waktu_scan')) {
            $payload['waktu_scan'] = $nowTime;
        } elseif (Schema::hasColumn('attendances', 'waktu')) {
            $payload['waktu'] = $nowTime;
        } elseif (Schema::hasColumn('attendances', 'jam_masuk')) {
            $payload['jam_masuk'] = $nowTime;
        } elseif (Schema::hasColumn('attendances', 'jam')) {
            $payload['jam'] = $nowTime;
        }

        if (Schema::hasColumn('attendances', 'keterangan')) {
            $payload['keterangan'] = $keterangan;
        }

        return $payload;
    }

    /**
     * Memproses hasil pemindaian kamera QR Code (AJAX JSON)
     */
    public function storeScan(Request $request)
    {
        if (!session()->has('user_logged_in')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Sesi login tidak aktif. Silakan login terlebih dahulu.'
            ], 401);
        }

        $studentId = trim((string) $request->student_id);
        $student = Student::find($studentId);

        if (!$student) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kartu QR tidak terdaftar dalam sistem!'
            ]);
        }

        $today = Carbon::today()->toDateString();
        $alreadyPresent = Attendance::where('student_id', $student->id)
            ->whereDate('tanggal', $today)
            ->exists();

        if ($alreadyPresent) {
            return response()->json([
                'status'  => 'error',
                'message' => $student->nama . ' sudah melakukan absensi hari ini!'
            ]);
        }

        Attendance::create($this->buildAttendancePayload($student, $today, 'Scan QR Code'));

        return response()->json([
            'status' => 'success',
            'siswa'  => [
                'nama'   => $student->nama,
                'kelas'  => $student->kelas,
                'ekskul' => $student->ekskul,
            ]
        ]);
    }

    /**
     * Memproses absen manual jika siswa lupa membawa kartu QR
     */
    public function storeManual(Request $request)
    {
        if (!session()->has('user_logged_in')) {
            return redirect()->route('login');
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
        ]);

        $student = Student::findOrFail($request->student_id);
        $today = Carbon::today()->toDateString();

        $alreadyPresent = Attendance::where('student_id', $student->id)
            ->whereDate('tanggal', $today)
            ->exists();

        if ($alreadyPresent) {
            return redirect()->back()->with('error', $student->nama . ' sudah tercatat hadir hari ini!');
        }

        Attendance::create($this->buildAttendancePayload($student, $today, 'Absen Manual'));

        return redirect()->back()->with('success', 'Absen manual berhasil dicatat untuk ' . $student->nama . ' (' . $student->ekskul . ').');
    }

    /**
     * Menampilkan halaman Rekapitulasi Laporan Absensi
     */
   public function report(Request $request)
    {
        if (!session()->has('user_logged_in')) {
            return redirect()->route('login');
        }

        $query = Attendance::with('student')->orderBy('tanggal', 'desc')->orderBy('id', 'desc');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('ekskul') && $request->ekskul !== 'all') {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('ekskul', $request->ekskul);
            });
        }

        $attendances = $query->get();

        // Otomatis memilih file view rekap yang tersedia di folder resources/views
        foreach (['attendance.report', 'admin.report', 'report', 'attendance.rekap', 'admin.rekap'] as $viewName) {
            if (view()->exists($viewName)) {
                return view($viewName, compact('attendances'));
            }
        }

        abort(404, 'File report.blade.php belum ditemukan di folder resources/views/attendance/ maupun resources/views/admin/.');
    }

    /**
     * Download backup database lengkap (.sql) khusus Admin untuk keperluan migrasi server
     */
    public function backupDatabase()
    {
        if (!session()->has('user_logged_in')) {
            return redirect()->route('login');
        }

        if (strtolower((string) session('user_role')) !== 'admin') {
            abort(403, 'Hanya Admin yang dapat mengunduh backup database.');
        }

        $dbName = config('database.connections.' . config('database.default') . '.database');
        $filename = 'backup_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', (string) $dbName) . '_' . Carbon::now()->format('Y-m-d_H-i-s') . '.sql';

        return response()->streamDownload(function () use ($dbName) {
            $pdo = DB::connection()->getPdo();
            $skipDataTables = ['sessions', 'cache', 'cache_locks'];

            echo "-- Backup Database Portal Absensi DELASTA\n";
            echo "-- Database: `{$dbName}`\n";
            echo "-- Generated: " . Carbon::now()->toDateTimeString() . " (" . config('app.timezone') . ")\n\n";
            echo "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
            echo "SET FOREIGN_KEY_CHECKS = 0;\n";
            echo "SET NAMES utf8mb4;\n\n";

            $tables = DB::select("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'");
            foreach ($tables as $tableObj) {
                $tableArr = array_values((array) $tableObj);
                $table = $tableArr[0];

                $createRow = DB::select("SHOW CREATE TABLE `{$table}`");
                $createArr = (array) $createRow[0];
                $createSql = $createArr['Create Table'] ?? array_values($createArr)[1];

                echo "-- --------------------------------------------------------\n";
                echo "-- Table structure for `{$table}`\n";
                echo "-- --------------------------------------------------------\n";
                echo "DROP TABLE IF EXISTS `{$table}`;\n";
                echo $createSql . ";\n\n";

                if (in_array($table, $skipDataTables, true)) {
                    continue;
                }

                $rows = DB::table($table)->cursor();
                $batch = [];
                $columnsSql = null;

                foreach ($rows as $row) {
                    $rowArr = (array) $row;
                    if ($columnsSql === null) {
                        $cols = array_map(fn ($c) => "`{$c}`", array_keys($rowArr));
                        $columnsSql = implode(', ', $cols);
                    }

                    $vals = array_map(function ($v) use ($pdo) {
                        if ($v === null) {
                            return 'NULL';
                        }
                        return $pdo->quote((string) $v);
                    }, array_values($rowArr));

                    $batch[] = '(' . implode(', ', $vals) . ')';

                    if (count($batch) >= 100) {
                        echo "INSERT INTO `{$table}` ({$columnsSql}) VALUES\n" . implode(",\n", $batch) . ";\n";
                        $batch = [];
                    }
                }

                if (!empty($batch)) {
                    echo "INSERT INTO `{$table}` ({$columnsSql}) VALUES\n" . implode(",\n", $batch) . ";\n";
                }

                echo "\n";
            }

            echo "SET FOREIGN_KEY_CHECKS = 1;\n";
        }, $filename, [
            'Content-Type' => 'application/sql; charset=UTF-8',
        ]);
    }
}