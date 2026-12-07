<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;

class LandingPage extends Controller
{
    public function index()
    {
        $profile = $this->getUserProfile();
        $quotes = $this->quotes();
        $quote = $quotes[array_rand($quotes)];

        return view('landing.index', compact('profile', 'quote'));
    }

    public function getUserProfile(): array
    {
        $user = auth()->user();

        $employee = Employee::where('user_id', $user->user_talenta_id)->first();

        return [
            // credentials
            'email' => $user->email,
            'role' => $user->role,

            // personal information
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,

            // profile information
            'mobile_phone' => $user->mobile_phone,
            'employment_duration' => str_replace(
                ['Year', 'Month'],
                ['Tahun', 'Bulan'],
                preg_replace('/\s*\d+\s*Day/', '', $employee?->employment_length_of_service ?? '-') 
            ),

            // job information
            'job_position' => $user->job_position,
            'organization_name' => $user->organization_name,
            'employment_branch' => $employee?->employment_branch ?? null,
        ];
    }
    public function getQuickAccess(string $route): RedirectResponse
    {
        $user = auth()->user();

        $allowedRoutes = ['home', 'absensi.index'];

        if ($user->canAccessOrganizationAdminPages()) {
            $allowedRoutes = array_merge($allowedRoutes, [
                'absen.pilih-pt',
                'karyawan.index',
                'absensi.evaluasi',
                'umut.index'
            ]);
        }

        if ($user->canAccessDivisionEvaluation()) {
            $allowedRoutes[] = 'absensi.evaluasi-divisi';
        }

        abort_unless(in_array($route, $allowedRoutes, true), 404);

        return redirect()->route($route);
    }

    public function quotes()
    {
        return [
            // Konsistensi dan produktivitas
            'Konsistensi hari ini adalah hasil yang lebih baik esok.',
            'Langkah kecil yang dilakukan setiap hari membawa perubahan besar.',
            'Hasil terbaik lahir dari usaha yang dilakukan dengan konsisten.',
            'Tidak harus sempurna, yang penting terus berkembang.',
            'Produktivitas bukan tentang seberapa sibuk, tetapi seberapa berarti.',
            'Setiap hari adalah kesempatan untuk menjadi lebih baik.',
            'Kemajuan dimulai ketika kita memilih untuk terus bergerak.',
            'Disiplin adalah jembatan antara tujuan dan pencapaian.',
            'Waktu yang digunakan dengan baik akan menghasilkan sesuatu yang berarti.',
            'Kerja yang terarah membawa hasil yang lebih bermakna.',

            // Semangat dan motivasi
            'Awali hari dengan tujuan, akhiri dengan pencapaian.',
            'Kesempatan baru selalu hadir bersama hari yang baru.',
            'Berikan yang terbaik dari apa yang bisa dilakukan hari ini.',
            'Semangat yang baik membuat pekerjaan terasa lebih ringan.',
            'Jangan menunggu kesempatan, persiapkan diri untuk menyambutnya.',
            'Setiap tantangan membawa ruang untuk bertumbuh.',
            'Keberhasilan dimulai dari keberanian untuk mencoba.',
            'Terus melangkah, bahkan ketika kemajuan terasa kecil.',
            'Hari yang produktif dimulai dari niat yang positif.',
            'Percayalah, setiap usaha memiliki nilai.',

            // Kerja sama dan kolaborasi
            'Tim yang kuat dibangun dari kepercayaan dan kepedulian.',
            'Pencapaian besar selalu memiliki cerita tentang kerja sama.',
            'Bersama, kita dapat menyelesaikan lebih banyak hal.',
            'Kolaborasi yang baik dimulai dari kemauan untuk saling memahami.',
            'Keberhasilan tim adalah hasil dari kontribusi setiap individu.',
            'Saling mendukung membuat perjalanan terasa lebih mudah.',
            'Perbedaan menjadi kekuatan ketika disatukan dengan tujuan.',
            'Komunikasi yang baik menciptakan kerja sama yang lebih kuat.',
            'Tim hebat tumbuh dari individu yang saling menghargai.',
            'Keberhasilan bersama dimulai dari kontribusi masing-masing.',

            // Pengembangan diri
            'Belajar adalah investasi yang selalu memberikan nilai.',
            'Setiap pengalaman membawa pelajaran yang berharga.',
            'Jangan berhenti belajar hanya karena sudah merasa mampu.',
            'Pertumbuhan dimulai ketika kita berani keluar dari kebiasaan.',
            'Kemampuan berkembang melalui latihan dan kemauan.',
            'Kesalahan bukan akhir, melainkan kesempatan untuk memahami.',
            'Teruslah belajar, karena selalu ada ruang untuk berkembang.',
            'Pribadi yang hebat tidak berhenti memperbaiki diri.',
            'Setiap tantangan dapat menjadi kesempatan untuk belajar.',
            'Kemampuan terbaik lahir dari proses yang terus dijalani.',

            // Profesionalisme dan tanggung jawab
            'Tanggung jawab adalah bentuk nyata dari profesionalisme.',
            'Integritas terlihat dari hal kecil yang dilakukan dengan benar.',
            'Kepercayaan dibangun melalui tindakan, bukan sekadar kata.',
            'Lakukan pekerjaan dengan sepenuh hati dan penuh tanggung jawab.',
            'Profesionalisme dimulai dari menghargai setiap proses.',
            'Komitmen yang kuat tercermin dalam setiap tindakan.',
            'Kualitas pekerjaan mencerminkan kepedulian terhadap hasil.',
            'Ketelitian hari ini mencegah kesalahan di kemudian hari.',
            'Kejujuran adalah fondasi dari kepercayaan.',
            'Pekerjaan yang baik dimulai dari sikap yang bertanggung jawab.',

            // Kepemimpinan dan inisiatif
            'Pemimpin yang baik memberi ruang bagi orang lain untuk berkembang.',
            'Inisiatif kecil dapat membawa perubahan yang besar.',
            'Kepemimpinan dimulai dari kemampuan memimpin diri sendiri.',
            'Dengarkan dengan baik sebelum mengambil keputusan.',
            'Inspirasi terbaik datang dari tindakan nyata.',
            'Pemimpin hebat membantu tim menemukan potensi terbaiknya.',
            'Keputusan yang baik lahir dari pemahaman yang matang.',
            'Jadilah bagian dari solusi, bukan sekadar pengamat masalah.',
            'Keberanian mengambil inisiatif membuka peluang baru.',
            'Mendukung pertumbuhan orang lain adalah bentuk kepemimpinan.',

            // Keseimbangan dan kesejahteraan
            'Kinerja yang baik tumbuh dari lingkungan kerja yang sehat.',
            'Istirahat yang cukup adalah bagian dari produktivitas.',
            'Keseimbangan membantu kita memberikan yang terbaik.',
            'Hargai proses, termasuk waktu untuk memulihkan energi.',
            'Lingkungan positif mendorong setiap orang berkembang.',
            'Kesejahteraan individu adalah bagian dari keberhasilan bersama.',
            'Bekerja dengan baik juga berarti menjaga diri dengan baik.',
            'Pikiran yang jernih membantu menghasilkan keputusan terbaik.',
            'Ruang kerja yang saling menghargai menciptakan energi positif.',
            'Kesuksesan bukan hanya tentang hasil, tetapi juga perjalanan.',

            // Adaptasi dan inovasi
            'Perubahan membuka jalan menuju kemungkinan yang baru.',
            'Terbuka terhadap ide baru adalah awal dari inovasi.',
            'Beradaptasi berarti siap menghadapi masa depan.',
            'Cara baru dapat membawa hasil yang lebih baik.',
            'Jangan takut berubah ketika perubahan membawa kebaikan.',
            'Inovasi dimulai dari keberanian mempertanyakan kebiasaan.',
            'Setiap masalah menyimpan peluang untuk menemukan solusi.',
            'Teruslah mencari cara untuk membuat pekerjaan lebih baik.',
            'Kemajuan membutuhkan pikiran terbuka dan tindakan nyata.',
            'Perubahan yang baik dimulai dari kemauan untuk mencoba.',

            // Apresiasi dan pencapaian
            'Setiap kontribusi memiliki arti bagi keberhasilan bersama.',
            'Apresiasi sederhana dapat memberikan semangat yang besar.',
            'Rayakan kemajuan, sekecil apa pun pencapaiannya.',
            'Hasil yang baik layak dihargai, begitu pula prosesnya.',
            'Setiap individu memiliki peran dalam perjalanan organisasi.',
            'Pencapaian hari ini adalah bekal untuk langkah berikutnya.',
            'Hargai usaha, dukung pertumbuhan, dan rayakan keberhasilan.',
            'Kesuksesan bersama dimulai dari menghargai setiap kontribusi.',
            'Perjalanan hebat tersusun dari banyak pencapaian kecil.',
            'Terima kasih atas setiap usaha yang membuat kita berkembang.',

            // Penutup dan inspirasi
            'Masa depan yang baik dibangun dari tindakan hari ini.',
            'Bekerja dengan tujuan membuat setiap langkah lebih berarti.',
            'Jadilah alasan mengapa lingkungan kerja menjadi lebih baik.',
            'Kualitas dimulai dari kepedulian terhadap hal sederhana.',
            'Setiap hari membawa kesempatan untuk menciptakan dampak positif.',
        ];
    }
}
