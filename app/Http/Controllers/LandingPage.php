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
            // Marcus Aurelius
            [
                'quote' => 'Jiwa manusia akan mengambil warna dari pikiran-pikirannya.',
                'author' => 'Marcus Aurelius',
                'source' => 'Meditations, V.16',
            ],

            // Socrates
            [
                'quote' => 'Hidup yang tidak pernah direnungkan, tidak layak dijalani.',
                'author' => 'Socrates',
                'source' => 'Plato, Apology, 38a',
            ],

            // Friedrich Nietzsche
            [
                'quote' => 'Barang siapa memiliki alasan untuk hidup, dapat menghadapi hampir segala keadaan.',
                'author' => 'Friedrich Nietzsche',
                'source' => 'Twilight of the Idols',
            ],

            // Obito Uchiha
            [
                'quote' => 'Lihatlah luka ini... Lubang di hatiku ini tidak bisa diisi oleh apa pun.',
                'author' => 'Obito Uchiha',
                'source' => 'Naruto Shippuden — Episode 371: Hole',
            ],

            // Seneca
            [
                'quote' => 'Kita lebih sering menderita dalam imajinasi daripada kenyataan.',
                'author' => 'Seneca',
                'source' => 'Letters to Lucilius, Letter 13',
            ],

            // Lao Tzu
            [
                'quote' => 'Perjalanan seribu mil dimulai dari satu langkah.',
                'author' => 'Lao Tzu',
                'source' => 'Tao Te Ching, Chapter 64',
            ],

            // Confucius
            [
                'quote' => 'Tidak masalah seberapa lambat kamu berjalan, selama kamu tidak berhenti.',
                'author' => 'Confucius',
                'source' => 'Attributed to Confucius',
            ],

            // Fyodor Dostoevsky
            [
                'quote' => 'Di atas segalanya, jangan pernah berbohong kepada diri sendiri.',
                'author' => 'Fyodor Dostoevsky',
                'source' => 'The Brothers Karamazov',
            ],

            // Albert Camus
            [
                'quote' => 'Di tengah musim dingin, aku menemukan bahwa ada musim panas yang tak terkalahkan di dalam diriku.',
                'author' => 'Albert Camus',
                'source' => 'Return to Tipasa',
            ],

            // Rumi
            [
                'quote' => 'Luka adalah tempat cahaya memasuki dirimu.',
                'author' => 'Jalaluddin Rumi',
                'source' => 'Attributed to Rumi',
            ],

            // Oscar Wilde
            [
                'quote' => 'Menjadi diri sendiri; semua orang lainnya sudah memiliki perannya masing-masing.',
                'author' => 'Oscar Wilde',
                'source' => 'Attributed to Oscar Wilde',
            ],

            // Viktor E. Frankl
            [
                'quote' => 'Ketika kita tidak lagi mampu mengubah keadaan, kita ditantang untuk mengubah diri sendiri.',
                'author' => 'Viktor E. Frankl',
                'source' => 'Man’s Search for Meaning',
            ],

            // J.R.R. Tolkien
            [
                'quote' => 'Bahkan orang terkecil pun dapat mengubah arah masa depan.',
                'author' => 'J.R.R. Tolkien',
                'source' => 'The Lord of the Rings',
            ],

            // Pain (Nagato)
            [
                'quote' => 'Rasakanlah rasa sakit. Orang yang tidak mengenal rasa sakit tidak akan memahami kedamaian sejati. Shinra Tensei',
                'author' => 'Nagato',
                'source' => 'Naruto Shippuden',
            ],

            // Wahyu
            [
                'quote' => 'Apa yang sudah tertakar, tidak tertukar.',
                'author' => 'Wahyu Prasetyo',
                'source' => 'Danpac HO',
            ],

            // Wahyu
            [
                'quote' => 'Gitar ku petik, bass ku betot. Hai nona cantik, i’m not a robot.',
                'author' => 'Wahyu Prasetyo',
                'source' => 'Danpac HO',
            ],

            // Wahyu
            [
                'quote' => 'Menang merayakan. Kalah menjelaskan.',
                'author' => 'Wahyu Prasetyo',
                'source' => 'Danpac HO',
            ],
        ];
    }
}
