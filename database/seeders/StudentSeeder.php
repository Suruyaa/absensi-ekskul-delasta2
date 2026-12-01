<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class FutsalStudentSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar lengkap peserta eskul Futsal dari data Excel
        $students = [
            ['nama' => 'Fadli Setiawan', 'kelas' => '7.2', 'ekskul' => 'Futsal'],
            ['nama' => 'Azka aldric putra', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Boby rahman', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Raffael gifari al-suvi', 'kelas' => '7.2', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad fazli nibras', 'kelas' => '7.6', 'ekskul' => 'Futsal'],
            ['nama' => 'Akbar Nuradaffa Pratama', 'kelas' => '7.5', 'ekskul' => 'Futsal'],
            ['nama' => 'Ahmad Rafa sujagat', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Fabrizio rafi zaidan', 'kelas' => '7.2', 'ekskul' => 'Futsal'],
            ['nama' => 'M.hikam al gifari', 'kelas' => '7.2', 'ekskul' => 'Futsal'],
            ['nama' => 'Ananda fhatir', 'kelas' => '7.5', 'ekskul' => 'Futsal'],
            ['nama' => 'Nabil', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Nufail khoirul hisyam', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Rhevan Hazard', 'kelas' => '7.6', 'ekskul' => 'Futsal'],
            ['nama' => 'Azzam shaikul', 'kelas' => '7.6', 'ekskul' => 'Futsal'],
            ['nama' => 'M.kenzi Januar suryana', 'kelas' => '7.2', 'ekskul' => 'Futsal'],
            ['nama' => 'Ahmad egi saputra', 'kelas' => '7.5', 'ekskul' => 'Futsal'],
            ['nama' => 'Akbar Al Ghifari', 'kelas' => '7.4', 'ekskul' => 'Futsal'],
            ['nama' => 'Fiqih putra m', 'kelas' => '7.4', 'ekskul' => 'Futsal'],
            ['nama' => 'Haikal Dinata', 'kelas' => '7.6', 'ekskul' => 'Futsal'],
            ['nama' => 'Erlangga satrio wibowo', 'kelas' => '7.8', 'ekskul' => 'Futsal'],
            ['nama' => 'Nur Fadilah hammam', 'kelas' => '7.6', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad Afta Al Fatih', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Muh.abian nabiil', 'kelas' => '7.4', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhamad Ega Pratama', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'M.bilal jabal nur', 'kelas' => '7.4', 'ekskul' => 'Futsal'],
            ['nama' => 'Putra daffa', 'kelas' => '7.6', 'ekskul' => 'Futsal'],
            ['nama' => 'Achmad Fatir Bayu samudra', 'kelas' => '7.6', 'ekskul' => 'Futsal'],
            ['nama' => 'Ahmad alvie Wiratman', 'kelas' => '7.9', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhamad Alif saputra', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad Miftahussurur', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'M.satria abadi', 'kelas' => '7.2', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhamad Fajri', 'kelas' => '7.8', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad kahfi', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad Nur Ihsan', 'kelas' => '7.7', 'ekskul' => 'Futsal'],
            ['nama' => 'M.zidan.jamael', 'kelas' => '7.4', 'ekskul' => 'Futsal'],
            ['nama' => 'M.fathir al fath', 'kelas' => '7.4', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad Haikal', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad Rifaldy', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Septian dwi saputra', 'kelas' => '7.4', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad fajar', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Reyvino afidin', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Hafidz Syahputra', 'kelas' => '7.2', 'ekskul' => 'Futsal'],
            ['nama' => 'Khoir nurrohmat', 'kelas' => '7.7', 'ekskul' => 'Futsal'],
            ['nama' => 'M. Hafiz alwan', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Arya', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Maulana A', 'kelas' => '7.2', 'ekskul' => 'Futsal'],
            ['nama' => 'Alif', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhamad hadi el yusuf', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Ziggy F', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad Ulul albab', 'kelas' => '8.5', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad febian Ardiansyah', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Arvy Rizkillah Ardiyansyah', 'kelas' => '8.3', 'ekskul' => 'Futsal'],
            ['nama' => 'Rifky Prastian Ananta', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Destian Arya Shandi', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'M.Yusuf', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Ahmad Dhika Syahputra', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Ahmad sabri', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad fikri ramadan', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhamad aviesina alfarisy', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Muhammad Rizky Fauzi', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'M.dimas ikhsan', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Bhayhaqi alfaridzy', 'kelas' => '8.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Rachel Maryam rochmani', 'kelas' => '7.2', 'ekskul' => 'Futsal'],
            ['nama' => 'Putri Rara kandita', 'kelas' => '7.6', 'ekskul' => 'Futsal'],
            ['nama' => 'Queen Asyura Kimora', 'kelas' => '7.6', 'ekskul' => 'Futsal'],
            ['nama' => 'Azril Nufail', 'kelas' => '7.1', 'ekskul' => 'Futsal'],
            ['nama' => 'Syaffana adellia putri', 'kelas' => '8.3', 'ekskul' => 'Futsal'],
            ['nama' => 'Aqilla hayya', 'kelas' => '8.3', 'ekskul' => 'Futsal'],
            ['nama' => 'Madinah nur Habibah', 'kelas' => '9.9', 'ekskul' => 'Futsal'],
            ['nama' => 'Salsika azka E.', 'kelas' => '8.6', 'ekskul' => 'Futsal'],
            ['nama' => 'Najla Septia Emyani', 'kelas' => '9.6', 'ekskul' => 'Futsal'],
            ['nama' => 'Hanny lieana wijaya', 'kelas' => '8.8', 'ekskul' => 'Futsal'],
            ['nama' => 'Luthfiatun najwa', 'kelas' => '9.8', 'ekskul' => 'Futsal'],
            ['nama' => 'Daviana rahmadani', 'kelas' => '9.6', 'ekskul' => 'Futsal'],
            ['nama' => 'Octavia cantika putri', 'kelas' => '7.3', 'ekskul' => 'Futsal'],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}