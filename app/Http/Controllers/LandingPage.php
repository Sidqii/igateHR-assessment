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

    public function quotes(): array
    {
        return [
            [
                'quote' => 'Kualitas bukanlah sebuah tindakan, melainkan sebuah kebiasaan.',
                'author' => 'Aristoteles',
                'source' => 'Kualitas',
            ],
            [
                'quote' => 'Keberhasilan adalah milik mereka yang tidak pernah berhenti belajar dan berinovasi.',
                'author' => 'B.J. Habibie',
                'source' => 'Inovasi',
            ],
            [
                'quote' => 'Hal-hal besar dalam bisnis tidak pernah dilakukan oleh satu orang, melainkan oleh sebuah tim.',
                'author' => 'Steve Jobs',
                'source' => 'Kolaborasi',
            ],
            [
                'quote' => 'Integritas adalah melakukan hal yang benar, bahkan ketika tidak ada seorang pun yang melihat.',
                'author' => 'C.S. Lewis',
                'source' => 'Integritas',
            ],
            [
                'quote' => 'Orang tidak akan peduli seberapa banyak yang Anda ketahui, sampai mereka tahu seberapa besar Anda peduli.',
                'author' => 'Theodore Roosevelt',
                'source' => 'Empati',
            ],
            [
                'quote' => 'Seseorang yang mampu memandang masalah sebagai peluang adalah calon pemenang sejati.',
                'author' => 'Bob Sadino',
                'source' => 'Ketangguhan',
            ],
            [
                'quote' => 'Cara terbaik untuk menemukan jati diri adalah dengan mengabdikan diri dalam melayani orang lain.',
                'author' => 'Mahatma Gandhi',
                'source' => 'Pelayanan',
            ],
            [
                'quote' => 'Kesuksesan tidak datang dari apa yang sesekali Anda lakukan, melainkan dari apa yang Anda lakukan secara konsisten.',
                'author' => 'Marie Forleo',
                'source' => 'Konsistensi',
            ],
            [
                'quote' => 'Bekerjalah dengan ikhlas dan penuh dedikasi, karena hasil yang baik selalu mengikuti proses yang jujur.',
                'author' => 'Mohammad Hatta',
                'source' => 'Integritas',
            ],
            [
                'quote' => 'Inovasi adalah pembeda antara seorang pemimpin dan seorang pengikut.',
                'author' => 'Steve Jobs',
                'source' => 'Inovasi',
            ],
            [
                'quote' => 'Jiwa manusia akan mengambil warna dari pikiran-pikirannya.',
                'author' => 'Marcus Aurelius',
                'source' => 'Mindset',
            ],
            [
                'quote' => 'Setiap orang adalah guru, setiap rumah adalah sekolah, dan setiap pengalaman adalah pelajaran berharga.',
                'author' => 'Ki Hajar Dewantara',
                'source' => 'Pembelajaran',
            ],
            [
                'quote' => 'Kekuatan sebuah tim terletak pada setiap anggotanya. Kekuatan setiap anggota terletak pada timnya.',
                'author' => 'Phil Jackson',
                'source' => 'Kolaborasi',
            ],
            [
                'quote' => 'Tugas kita bukanlah untuk berhasil, tugas kita adalah mencoba, karena di dalam mencoba itulah kita menemukan kesempatan untuk berhasil.',
                'author' => 'Buya Hamka',
                'source' => 'Ketangguhan',
            ],
            [
                'quote' => 'Jangan pernah meragukan kemampuan sekelompok kecil orang yang peduli dan berkomitmen untuk mengubah dunia.',
                'author' => 'Margaret Mead',
                'source' => 'Kolaborasi',
            ],
            [
                'quote' => 'Cara terbaik untuk memprediksi masa depan adalah dengan menciptakannya.',
                'author' => 'Peter Drucker',
                'source' => 'Inovasi',
            ],
            [
                'quote' => 'Jadilah perubahan yang ingin Anda lihat di dunia.',
                'author' => 'Mahatma Gandhi',
                'source' => 'Kepemimpinan',
            ],
            [
                'quote' => 'Tidak ada hal hebat yang pernah dicapai tanpa antusiasme.',
                'author' => 'Ralph Waldo Emerson',
                'source' => 'Semangat',
            ],
            [
                'quote' => 'Disiplin adalah jembatan antara tujuan dan pencapaian.',
                'author' => 'Jim Rohn',
                'source' => 'Disiplin',
            ],
            [
                'quote' => 'Keunggulan bukan tentang menjadi sempurna, melainkan tentang terus menjadi lebih baik dari hari kemarin.',
                'author' => 'Unknown',
                'source' => 'Kualitas',
            ],
            [
                'quote' => 'Terkadang kita harus berjalan melewati badai untuk benar-benar menghargai indahnya langit yang cerah.',
                'author' => 'R.A. Kartini',
                'source' => 'Ketangguhan',
            ],
            [
                'quote' => 'Jika Anda ingin berjalan cepat, berjalanlah sendiri. Jika Anda ingin berjalan jauh, berjalanlah bersama-sama.',
                'author' => 'Pepatah Afrika',
                'source' => 'Kolaborasi',
            ],
            [
                'quote' => 'Kepercayaan membutuhkan waktu bertahun-tahun untuk dibangun, hitungan detik untuk dihancurkan, dan selamanya untuk diperbaiki.',
                'author' => 'Warren Buffett',
                'source' => 'Integritas',
            ],
            [
                'quote' => 'Bukan karena sesuatu itu sulit maka kita tidak berani, tetapi karena kita tidak berani maka sesuatu itu menjadi sulit.',
                'author' => 'Seneca',
                'source' => 'Keberanian',
            ],
            [
                'quote' => 'Kesehatan adalah kekayaan yang paling berharga; melayaninya adalah panggilan mulia.',
                'author' => 'Virgil',
                'source' => 'Kesehatan',
            ],
            [
                'quote' => 'Berpikir besar, mulai dari yang kecil, dan bergeraklah dengan cepat.',
                'author' => 'J.B. Sumarlin',
                'source' => 'Eksekusi',
            ],
            [
                'quote' => 'Satu-satunya cara untuk melakukan pekerjaan hebat adalah dengan mencintai apa yang Anda lakukan.',
                'author' => 'Steve Jobs',
                'source' => 'Semangat',
            ],
            [
                'quote' => 'Fokuslah untuk menjadi produktif, bukan sekadar sibuk.',
                'author' => 'Tim Ferriss',
                'source' => 'Produktivitas',
            ],
            [
                'quote' => 'Seorang pemimpin adalah orang yang mengetahui jalan, melewati jalan tersebut, dan menunjukkan jalan itu kepada orang lain.',
                'author' => 'John C. Maxwell',
                'source' => 'Kepemimpinan',
            ],
            [
                'quote' => 'Kemajuan yang kecil setiap hari akan menghasilkan pencapaian besar di masa depan.',
                'author' => 'Satya Nadella',
                'source' => 'Konsistensi',
            ],
            [
                'quote' => 'Empati adalah melihat dengan mata orang lain, mendengarkan dengan telinga orang lain, dan merasakan dengan hati orang lain.',
                'author' => 'Alfred Adler',
                'source' => 'Empati',
            ],
            [
                'quote' => 'Orang yang hebat bukanlah orang yang tidak pernah gagal, tetapi orang yang selalu bangkit setiap kali jatuh.',
                'author' => 'Nelson Mandela',
                'source' => 'Ketangguhan',
            ],
            [
                'quote' => 'Bekerja keras saja tidak cukup, kita juga harus bekerja cerdas dan tulus.',
                'author' => 'Chairul Tanjung',
                'source' => 'Produktivitas',
            ],
            [
                'quote' => 'Standar tinggi menciptakan hasil yang luar biasa.',
                'author' => 'Brian Tracy',
                'source' => 'Kualitas',
            ],
            [
                'quote' => 'Nilai sejati dari seseorang ditentukan oleh seberapa banyak kebaikan yang ia berikan bagi sesama.',
                'author' => 'Albert Einstein',
                'source' => 'Pelayanan',
            ],
            [
                'quote' => 'Jangan pernah berhenti bermimpi, karena dari mimpilah segala karya besar dimulai.',
                'author' => 'B.J. Habibie',
                'source' => 'Inovasi',
            ],
            [
                'quote' => 'Komunikasi yang baik adalah fondasi dari setiap kerja sama yang sukses.',
                'author' => 'Lee Iacocca',
                'source' => 'Kolaborasi',
            ],
            [
                'quote' => 'Tindakan kecil yang konsisten jauh lebih berdampak daripada niat besar yang ditunda.',
                'author' => 'Robin Sharma',
                'source' => 'Konsistensi',
            ],
            [
                'quote' => 'Orang bijak belajar dari pengalaman sendiri, orang yang lebih bijak belajar dari pengalaman orang lain.',
                'author' => 'Eleanor Roosevelt',
                'source' => 'Pembelajaran',
            ],
            [
                'quote' => 'Pelanggan Anda yang paling tidak puas adalah sumber belajar Anda yang paling berharga.',
                'author' => 'Bill Gates',
                'source' => 'Pelayanan',
            ],
            [
                'quote' => 'Keberanian bukan berarti tidak adanya rasa takut, melainkan keputusan bahwa ada sesuatu yang lebih penting dari rasa takut itu.',
                'author' => 'Ambrose Redmoon',
                'source' => 'Keberanian',
            ],
            [
                'quote' => 'Masa depan tergantung pada apa yang Anda lakukan hari ini.',
                'author' => 'Mahatma Gandhi',
                'source' => 'Disiplin',
            ],
            [
                'quote' => 'Jika kita tidak menjaga kesehatan dan energi kita hari ini, kita tidak bisa melayani dengan maksimal esok hari.',
                'author' => 'Jim Loehr',
                'source' => 'Kesehatan',
            ],
            [
                'quote' => 'Kejujuran adalah mata uang yang berlaku di mana saja.',
                'author' => 'Pramoedya Ananta Toer',
                'source' => 'Integritas',
            ],
            [
                'quote' => 'Mulailah dari tempat Anda berada, gunakan apa yang Anda miliki, dan lakukan apa yang Anda bisa.',
                'author' => 'Arthur Ashe',
                'source' => 'Eksekusi',
            ],
            [
                'quote' => 'Teknologi dan sistem hanyalah alat; manusialah yang memberi makna dan nilai di baliknya.',
                'author' => 'Bill Gates',
                'source' => 'Inovasi',
            ],
            [
                'quote' => 'Ketenangan dalam menghadapi tekanan adalah ciri utama seorang profesional sejati.',
                'author' => 'Epictetus',
                'source' => 'Mindset',
            ],
            [
                'quote' => 'Semakin dekat kita dengan kebutuhan pelanggan, semakin besar dampak positif yang bisa kita berikan.',
                'author' => 'Jeff Bezos',
                'source' => 'Pelayanan',
            ],
            [
                'quote' => 'Kerja sama tim mengubah masalah menjadi solusi, dan target menjadi pencapaian.',
                'author' => 'Helen Keller',
                'source' => 'Kolaborasi',
            ],
            [
                'quote' => 'Setiap hari adalah kesempatan baru untuk menjadi lebih dekat, lebih peduli, dan lebih bermanfaat.',
                'author' => 'Danpac Spirit',
                'source' => 'Empati',
            ],
            [
                'quote' => 'Kualitas terbaik lahir dari perhatian terhadap detail-detail kecil.',
                'author' => 'John Wooden',
                'source' => 'Kualitas',
            ],
            [
                'quote' => 'Pemimpin sejati tidak menciptakan pengikut, melainkan menciptakan lebih banyak pemimpin.',
                'author' => 'Tom Peters',
                'source' => 'Kepemimpinan',
            ],
            [
                'quote' => 'Pendidikan dan pembelajaran adalah senjata paling ampuh untuk mengubah dunia.',
                'author' => 'Nelson Mandela',
                'source' => 'Pembelajaran',
            ],
            [
                'quote' => 'Jangan takut melangkah pelan, takutlah jika hanya berdiri diam di tempat.',
                'author' => 'Pepatah Tiongkok',
                'source' => 'Konsistensi',
            ],
            [
                'quote' => 'Kerja sama yang baik bukan tentang siapa yang paling menonjol, melainkan siapa yang paling siap membantu.',
                'author' => 'Simon Sinek',
                'source' => 'Kolaborasi',
            ],
            [
                'quote' => 'Di mana ada kemauan yang kuat, di situ selalu terbuka jalan.',
                'author' => 'Pepatah Indonesia',
                'source' => 'Ketangguhan',
            ],
            [
                'quote' => 'Melayani dengan hati adalah bentuk kepemimpinan tertinggi.',
                'author' => 'Robert K. Greenleaf',
                'source' => 'Pelayanan',
            ],
            [
                'quote' => 'Waktu adalah aset yang paling adil; setiap orang memiliki 24 jam yang sama untuk menciptakan dampak.',
                'author' => 'Stephen Covey',
                'source' => 'Produktivitas',
            ],
            [
                'quote' => 'Gagal itu biasa, tetapi bangkit kembali dan belajar darinya adalah luar biasa.',
                'author' => 'B.J. Habibie',
                'source' => 'Ketangguhan',
            ],
            [
                'quote' => 'Perubahan tidak selalu membawa pertumbuhan, tetapi tanpa perubahan tidak akan ada pertumbuhan.',
                'author' => 'Roy T. Bennett',
                'source' => 'Inovasi',
            ],
            [
                'quote' => 'Hormati prosesnya; pohon besar pun tumbuh dari benih kecil yang dirawat setiap hari.',
                'author' => 'Unknown',
                'source' => 'Konsistensi',
            ],
            [
                'quote' => 'Mendengarkan dengan penuh perhatian adalah bentuk penghormatan paling tulus kepada sesama.',
                'author' => 'Stephen Covey',
                'source' => 'Empati',
            ],
            [
                'quote' => 'Sikap positif bukan berarti mengabaikan masalah, melainkan meyakini bahwa setiap masalah memiliki solusi.',
                'author' => 'Zig Ziglar',
                'source' => 'Mindset',
            ],
            [
                'quote' => 'Tanggung jawab adalah harga dari kebesaran.',
                'author' => 'Winston Churchill',
                'source' => 'Integritas',
            ],
            [
                'quote' => 'Jangan menunggu kesempatan yang sempurna; ambillah kesempatan yang ada dan jadikan ia sempurna.',
                'author' => 'George Bernard Shaw',
                'source' => 'Eksekusi',
            ],
            [
                'quote' => 'Sebaik-baik manusia adalah yang paling bermanfaat bagi orang lain.',
                'author' => 'Hadis Riwayat Ahmad',
                'source' => 'Pelayanan',
            ],
            [
                'quote' => 'Kreativitas adalah kecerdasan yang sedang bersenang-senang.',
                'author' => 'Albert Einstein',
                'source' => 'Inovasi',
            ],
            [
                'quote' => 'Disiplin diri adalah kemampuan melakukan hal yang seharusnya dilakukan, bahkan ketika Anda sedang tidak ingin melakukannya.',
                'author' => 'Elbert Hubbard',
                'source' => 'Disiplin',
            ],
            [
                'quote' => 'Kesalahan adalah bukti bahwa Anda sedang mencoba dan bertumbuh.',
                'author' => 'Unknown',
                'source' => 'Pembelajaran',
            ],
            [
                'quote' => 'Tidak ada rahasia untuk sukses. Ia adalah hasil dari persiapan, kerja keras, dan belajar dari kegagalan.',
                'author' => 'Colin Powell',
                'source' => 'Produktivitas',
            ],
            [
                'quote' => 'Bekerjalah dengan standar yang membuat Anda bangga menandatanganinya.',
                'author' => 'Unknown',
                'source' => 'Kualitas',
            ],
            [
                'quote' => 'Kepercayaan adalah pelumas utama yang membuat organisasi bergerak dengan cepat dan efisien.',
                'author' => 'Warren Bennis',
                'source' => 'Integritas',
            ],
            [
                'quote' => 'Tetaplah rendah hati dalam keberhasilan dan tetaplah tegar dalam tantangan.',
                'author' => 'Mohammad Hatta',
                'source' => 'Kepemimpinan',
            ],
            [
                'quote' => 'Kebaikan kecil yang Anda lakukan hari ini bisa berarti sangat besar bagi seseorang di esok hari.',
                'author' => 'Mark Twain',
                'source' => 'Empati',
            ],
            [
                'quote' => 'Jika rencana A tidak berhasil, masih ada 25 huruf lain dalam alfabet. Tetap tenang dan cari solusinya.',
                'author' => 'Claire Cook',
                'source' => 'Ketangguhan',
            ],
            [
                'quote' => 'Batas terbesar dari pencapaian kita besok adalah keraguan kita hari ini.',
                'author' => 'Franklin D. Roosevelt',
                'source' => 'Keberanian',
            ],
            [
                'quote' => 'Kesehatan tubuh dan ketenangan pikiran adalah fondasi dari produktivitas jangka panjang.',
                'author' => 'Dalai Lama',
                'source' => 'Kesehatan',
            ],
            [
                'quote' => 'Sukses terbesar dalam hidup bukanlah tidak pernah jatuh, melainkan selalu bangkit lebih kuat.',
                'author' => 'Confucius',
                'source' => 'Ketangguhan',
            ],
            [
                'quote' => 'Setiap pekerjaan yang dilakukan dengan sungguh-sungguh memiliki martabat dan nilai yang mulia.',
                'author' => 'Martin Luther King Jr.',
                'source' => 'Semangat',
            ],
            [
                'quote' => 'Visi tanpa eksekusi hanyalah halusinasi.',
                'author' => 'Thomas A. Edison',
                'source' => 'Eksekusi',
            ],
            [
                'quote' => 'Budaya perusahaan adalah bagaimana tim berperilaku ketika pimpinan sedang tidak berada di ruangan.',
                'author' => 'Herb Kelleher',
                'source' => 'Integritas',
            ],
            [
                'quote' => 'Rasa syukur mengubah apa yang kita miliki menjadi cukup, bahkan lebih dari cukup.',
                'author' => 'Melody Beattie',
                'source' => 'Mindset',
            ],
            [
                'quote' => 'Orang yang terus belajar akan selalu muda dan relevan di zamannya.',
                'author' => 'Henry Ford',
                'source' => 'Pembelajaran',
            ],
            [
                'quote' => 'Semakin keras Anda berlatih dan mempersiapkan diri, semakin beruntung Anda akan terlihat.',
                'author' => 'Gary Player',
                'source' => 'Disiplin',
            ],
            [
                'quote' => 'Jangan pernah meremehkan dampak dari satu sapaan hangat dan pelayanan yang tulus.',
                'author' => 'Maya Angelou',
                'source' => 'Empati',
            ],
            [
                'quote' => 'Persatuan dan kerja sama adalah kunci untuk menaklukkan tantangan yang terasa mustahil.',
                'author' => 'Soekarno',
                'source' => 'Kolaborasi',
            ],
            [
                'quote' => 'Fokus adalah seni mengatakan tidak pada hal-hal baik demi mencapai hal-hal yang luar biasa.',
                'author' => 'Steve Jobs',
                'source' => 'Produktivitas',
            ],
            [
                'quote' => 'Menjadi tepercaya adalah pujian yang lebih besar daripada sekadar disukai.',
                'author' => 'George MacDonald',
                'source' => 'Integritas',
            ],
            [
                'quote' => 'Setiap pagi kita lahir kembali. Apa yang kita lakukan hari ini adalah yang paling penting.',
                'author' => 'Buddha',
                'source' => 'Semangat',
            ],
            [
                'quote' => 'Pencapaian luar biasa selalu dimulai dari keputusan untuk mencoba.',
                'author' => 'Gail Devers',
                'source' => 'Keberanian',
            ],
            [
                'quote' => 'Jaga energi Anda sebaik Anda menjaga waktu Anda.',
                'author' => 'Tony Schwartz',
                'source' => 'Kesehatan',
            ],
            [
                'quote' => 'Kemenangan yang paling indah adalah ketika seluruh tim merayakannya bersama.',
                'author' => 'Michael Jordan',
                'source' => 'Kolaborasi',
            ],
            [
                'quote' => 'Kualitas pelayanan kita adalah cerminan dari seberapa besar kita menghargai kepercayaan orang lain.',
                'author' => 'Shep Hyken',
                'source' => 'Pelayanan',
            ],
            [
                'quote' => 'Jangan membandingkan bab 1 Anda dengan bab 20 orang lain.',
                'author' => 'Unknown',
                'source' => 'Mindset',
            ],
            [
                'quote' => 'Keunggulan adalah melakukan pekerjaan biasa dengan cara yang luar biasa baik.',
                'author' => 'Booker T. Washington',
                'source' => 'Kualitas',
            ],
            [
                'quote' => 'Jika Anda ingin mengubah hasil, mulailah dengan mengubah kebiasaan harian Anda.',
                'author' => 'James Clear',
                'source' => 'Konsistensi',
            ],
            [
                'quote' => 'Seorang profesional tetap memberikan yang terbaik bahkan pada hari ketika suasana hati sedang tidak ideal.',
                'author' => 'Unknown',
                'source' => 'Disiplin',
            ],
            [
                'quote' => 'Teknologi mempercepat proses, tetapi empati dan kepercayaan membangun hubungan jangka panjang.',
                'author' => 'Danpac Spirit',
                'source' => 'Empati',
            ],
            [
                'quote' => 'Berani mencoba hal baru adalah langkah pertama menuju inovasi yang bermakna.',
                'author' => 'R.A. Kartini',
                'source' => 'Inovasi',
            ],
            [
                'quote' => 'Dekat dengan hati, cepat dalam solusi, dan tulus dalam melayani.',
                'author' => 'Danpac Spirit',
                'source' => 'Pelayanan',
            ],
        ];
    }
}
