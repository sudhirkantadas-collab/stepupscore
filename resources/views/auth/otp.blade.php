<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter OTP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-xl shadow-md p-8 w-full max-w-md">
        <h1 class="text-2xl font-bold mb-2 text-center">Verify OTP</h1>
        <p class="text-sm text-gray-500 text-center mb-6">
            Enter the 6-digit OTP sent to your registered email.
        </p>

        @if (session('status'))
            <div class="bg-green-100 text-green-800 rounded p-3 mb-4 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 rounded p-3 mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('auth.otp.verify') }}">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">One-Time Password</label>
                <input
                    type="text"
                    name="otp"
                    maxlength="6"
                    inputmode="numeric"
                    pattern="\d{6}"
                    autofocus
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 text-center text-2xl tracking-widest focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 text-white rounded-lg px-4 py-2 font-semibold hover:bg-blue-700 transition"
            >
                Verify & Login
            </button>
        </form>

        <form method="POST" action="{{ route('auth.otp.resend') }}" class="mt-4 text-center">
            @csrf
            <button type="submit" class="text-sm text-blue-600 hover:underline">
                Resend OTP
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="{{ route('auth.login') }}" class="text-sm text-gray-500 hover:underline">
                ← Back to Login
            </a>
        </div>
    </div>
</body>
</html>