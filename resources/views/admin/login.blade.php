<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - LearnHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-600 to-purple-700 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">LearnHub Admin</h1>
            <p class="text-gray-600">Sign in to access the admin panel</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4 mb-6">
            <p class="font-semibold text-indigo-800 mb-2">Test Credentials:</p>
            <div class="text-sm text-indigo-700 space-y-1">
                <p><strong>Email:</strong> admin@learningplatform.com</p>
                <p><strong>Password:</strong> admin123</p>
                <p class="mt-3"><strong>Email:</strong> manager@learningplatform.com</p>
                <p><strong>Password:</strong> manager123</p>
            </div>
        </div>

        <form action="{{ route('admin.login') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Email Address</label>
                <input type="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Enter your email">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Enter your password">
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-700 text-white py-3 rounded-lg font-bold hover:from-indigo-700 hover:to-purple-800 transition transform hover:scale-105">
                Sign In
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="/" class="text-indigo-600 hover:underline">← Back to Home</a>
        </div>
    </div>
</body>
</html>
