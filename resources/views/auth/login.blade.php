<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BusTicket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-600 to-indigo-800 min-h-screen flex items-center justify-center p-4">
    <div class="absolute top-4 left-4">
        <a href="/" class="text-white/70 hover:text-white flex items-center gap-2 text-sm transition">
            <i class="fas fa-arrow-left"></i> Back to Homepage
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-blue-600 p-6 text-center relative">
            <div class="text-white text-4xl mb-2"><i class="fas fa-bus"></i></div>
            <h1 class="text-2xl font-bold text-white">BusTicket</h1>
            <p class="text-blue-200 text-sm mt-1">Enterprise Reservation Platform</p>
        </div>

        <div class="p-8">
            @if($errors->count())
                <div class="bg-red-50 text-red-600 text-sm p-3 rounded-lg mb-4 space-y-1">
                    @foreach($errors->all() as $err)
                        <p>{{ $err }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/login" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', 'admin@busticket.com') }}" required
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" value="password" required
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
                <button type="submit"
                        class="w-full bg-blue-600 text-white py-2.5 rounded-lg hover:bg-blue-700 transition font-medium">
                    Sign In
                </button>
            </form>

            <div class="mt-6 p-4 bg-gray-50 rounded-lg text-sm text-gray-500">
                <p class="font-medium text-gray-700 mb-1">Demo Credentials:</p>
                <p>Admin: <code class="bg-gray-200 px-1 rounded">admin@busticket.com</code> / <code class="bg-gray-200 px-1 rounded">password</code></p>
                <p class="mt-1">Company: <code class="bg-gray-200 px-1 rounded">company@busticket.com</code> / <code class="bg-gray-200 px-1 rounded">password</code></p>
            </div>
        </div>
    </div>
</body>
</html>
