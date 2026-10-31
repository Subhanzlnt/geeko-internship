<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Site;
use App\Models\User;

class LandingController extends Controller
{
    public function index()
    {
        $site = Site::first() ?? new Site([
            'site_name' => 'INTERNSHIP GEEKO KOMPUTER INDONESIA',
            'site_phone' => '083831389500',
            'site_email' => 'abiyazid95@gmail.com',
            'site_address' => 'Geeko Komputer One stop service laptop cab kampus UNESA terbaik NO 1 di surabaya',
            'site_description' => 'Sistem Informasi Manajemen Absensi, Logbook Harian, dan Rekrutmen Magang PT Geeko Komputer Indonesia',
            'site_logo' => 'geeko1.png',
        ]);

        $interns = User::where('role', 'intern')
            ->with(['internProfile.school', 'internProfile.building', 'internProfile.shift'])
            ->latest()
            ->get();

        $alumniBatches = [
            [
                'photo' => 'ypm12024.jpg',
                'school' => 'SMK YPM 1 TAMAN SIDOARJO',
                'period' => 'Januari - Juni 2024',
                'members' => ['Bima Putra Renaldiono', 'Alfanu Lukmanul Hakim', 'Billy Rhasaya Sanjaya', 'Apriansyah Dwi Rangga', 'Achmad Saibul Sofi', 'Aditya Ardiansyah Putra', 'M. Almer Amadis'],
            ],
            [
                'photo' => 'muh2-2024.jpg',
                'school' => 'SMK MUHAMMADIYAH 2 SURABAYA',
                'period' => 'Oktober 2023 - Maret 2024',
                'members' => ['Yudi Ahmad Prasetyo', 'Narendra Mahisal Qolbi'],
            ],
            [
                'photo' => 'ypmwin.jpg',
                'school' => 'SMK YPM 1 TAMAN SIDOARJO',
                'period' => 'Juli - Desember 2023',
                'members' => ['Mochammad Dandi Irfansyah Ramadhan', 'Muhammad Fariel Firmansyah', 'Muhammad Fitzal Syibra Ilahi', 'Moh. Raditya Prabawa Ananta', 'Mochamad Barkah Ramadhany', 'Mochamad Fathur Rahman'],
            ],
            [
                'photo' => 'jafar.jpg',
                'school' => 'SMK MUHAMMADIYAH 5 BABAT',
                'period' => 'Agustus - November 2023',
                'members' => ["Ja'far Karim Nugraha"],
            ],
            [
                'photo' => 'smksungir.jpg',
                'school' => 'SMK SUNAN GIRI MENGANTI',
                'period' => 'Mei - Oktober 2023',
                'members' => ['Bambang Cahyo Atmojo', 'Dewangga Hedionsaputra'],
            ],
            [
                'photo' => 'smkmuh5.jpg',
                'school' => 'SMK MUHAMMADIYAH 5 BABAT',
                'period' => 'Agustus - Oktober 2023',
                'members' => ['Muhammad Zain Al Hadiyulloh', 'Ahmad Hidayat Suma Saputra', 'Nanda Rifki Hananta'],
            ],
            [
                'photo' => 'okeb.jpeg',
                'school' => 'SMK YPM 1 TAMAN SIDOARJO',
                'period' => 'Januari - Juni 2023',
                'members' => ['Adrian Luciano Ramadhana', 'Abel Khafid Maheswara', 'Achmad Taufik Firmansyah', 'Andra Maulana'],
            ],
            [
                'photo' => 'muh2.jpg',
                'school' => 'SMK MUHAMMADIYAH 2 SIDOARJO',
                'period' => 'Januari - April 2023',
                'members' => ['Tora Sultan Rabbani', 'M. Brilliant F.M.'],
            ],
            [
                'photo' => 'smkwidang.jpg',
                'school' => 'SMK NEGERI WIDANG TUBAN',
                'period' => 'Januari - April 2023',
                'members' => ['Moch Aditya Pratama', 'Raffy Andre Saputra P.', 'Moch Rafly Kevin Maulana', 'M. Fahmi Gerrad Ali Muttaqin'],
            ],
            [
                'photo' => 'R.jpeg',
                'school' => 'SMK NEGERI 1 SURABAYA',
                'period' => 'Desember 2022 - Maret 2023',
                'members' => ['Rafinara Ardhani Abhinaya', 'Rafa Taaqif Putra Diandra'],
            ],
            [
                'photo' => 'www.jpeg',
                'school' => 'SMK YPM 1 TAMAN SIDOARJO',
                'period' => 'Juli - Desember 2022',
                'members' => ['Reyhan Armindra Megantara', 'Nando Edi', 'Naufal Hilmi'],
            ],
        ];

        return view('landing', compact('site', 'interns', 'alumniBatches'));
    }
}
