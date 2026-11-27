<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>IgateHR</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

</head>

<body>
    <section class="bg-blue-50 dark:bg-gray-900">
        <div class="h-screen flex flex-col items-center justify-center px-6 py-8 mx-auto lg:py-0">
            <a href="#" class="flex items-center mb-6 text-2xl font-semibold text-gray-900 dark:text-white">
                <img class="w-64" src="{{ asset('img/danpac-logo-blue.png') }}" alt="logo">
            </a>
            <div
                class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1
                        class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                        Sign in to your account
                    </h1>

                    <form class="space-y-4 md:space-y-6" method="POST" action="/login">
                        @csrf
                        <div>
                            <label for="email"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your email</label>
                            <input type="email" name="email" id="email"
                                class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="name@company.com" required="">
                        </div>
                        <div>
                            <label for="password"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password</label>
                            <input type="password" name="password" id="password" placeholder="••••••••"
                                class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                required="">
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="remember" aria-describedby="remember" name="remember" type="checkbox"
                                        class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-blue-600 dark:ring-offset-gray-800">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="remember" class="text-gray-500 dark:text-gray-300">Remember me</label>
                                </div>
                            </div>
                            <a href="/forgot-password"
                                class="text-sm font-medium text-blue-600 hover:underline dark:text-blue-500">Forgot
                                password?</a>
                        </div>
                        <button type="submit"
                            class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Sign
                            in
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>


    {{-- Javascript --}}
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                // redirect ke home setelah sukses login
                window.location.href = "{{ url('/home') }}";
            });
        </script>
    @endif

    @if (session('failed'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('failed') }}",
                showConfirmButton: true
            });
        </script>
    @endif

    @if (session('status'))
        @php
            $status = session('status');
            $pesan = match ($status) {
                'passwords.sent' => 'Tautan reset password sudah dikirim ke email Anda.',
                'passwords.reset' => 'Password Anda berhasil direset. Silakan login kembali.',
                'passwords.user' => 'Email tidak ditemukan.',
                'passwords.token' => 'Token reset password tidak valid atau sudah kadaluarsa.',
                default => 'Terjadi kesalahan, coba lagi.',
            };

            // tentukan icon
            $icon = in_array($status, ['passwords.sent', 'passwords.reset']) ? 'success' : 'error';
        @endphp

        <script>
            Swal.fire({
                icon: '{{ $icon }}',
                title: '{{ $icon === 'success' ? 'Berhasil!' : 'Gagal!' }}',
                text: "{{ $pesan }}",
                timer: {{ $icon === 'success' ? 3000 : 'null' }}, // sukses auto-close, error tidak
                showConfirmButton: {{ $icon === 'success' ? 'false' : 'true' }}
            }).then(() => {
                // Kalau password berhasil direset → redirect ke login
                @if ($status === 'passwords.reset')
                    window.location.href = "{{ route('login') }}";
                @endif
            });
        </script>
    @endif

    @if ($errors->any())
        @php
            $firstError = $errors->first();
            $pesanError = match ($firstError) {
                'validation.min.string' => 'Password minimal 8 karakter.',
                'validation.confirmed' => 'Password dan Confirmation Password harus sama.',
                default => $firstError,
            };
        @endphp

        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ $pesanError }}",
                showConfirmButton: true // user harus klik OK
            });
        </script>
    @endif

</body>

</html>
