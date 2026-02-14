<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub - Online Learning Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-8">
                    <a href="/" class="text-2xl font-bold">LearnHub</a>
                    <div class="hidden md:flex space-x-6">
                        <a href="/" class="hover:text-indigo-200 transition">Home</a>
                        <a href="/courses" class="hover:text-indigo-200 transition">Courses</a>
                        <a href="/instructors" class="hover:text-indigo-200 transition">Instructors</a>
                        <a href="/about" class="hover:text-indigo-200 transition">About</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.login') }}" class="bg-white text-indigo-600 px-4 py-2 rounded-lg font-semibold hover:bg-indigo-50 transition">Admin Login</a>
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-xl font-bold mb-4">LearnHub</h3>
                <p class="text-gray-400">Empowering learners worldwide with quality online education.</p>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="/" class="hover:text-white transition">Home</a></li>
                    <li><a href="/courses" class="hover:text-white transition">Courses</a></li>
                    <li><a href="/instructors" class="hover:text-white transition">Instructors</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Support</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="/help" class="hover:text-white transition">Help Center</a></li>
                    <li><a href="/contact" class="hover:text-white transition">Contact Us</a></li>
                    <li><a href="/faq" class="hover:text-white transition">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Connect</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="#" class="hover:text-white transition">Twitter</a></li>
                    <li><a href="#" class="hover:text-white transition">LinkedIn</a></li>
                    <li><a href="#" class="hover:text-white transition">Facebook</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-700 py-6 text-center text-sm">
            <p>© {{ date('Y') }} LearnHub. All rights reserved.</p>
            <p class="mt-2">Made with ❤️ by <a href="https://laracopilot.com/" target="_blank" class="hover:underline">LaraCopilot</a></p>
        </div>
    </footer>
</body>
</html>
