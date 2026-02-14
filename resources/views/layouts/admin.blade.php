<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - LearnHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <aside class="w-64 bg-gradient-to-b from-indigo-700 to-purple-800 text-white">
            <div class="p-6">
                <h1 class="text-2xl font-bold">LearnHub Admin</h1>
                <p class="text-indigo-200 text-sm mt-1">Welcome, {{ session('admin_user', 'Admin') }}</p>
            </div>
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="block px-6 py-3 hover:bg-indigo-600 transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.instructors.index') }}" class="block px-6 py-3 hover:bg-indigo-600 transition {{ request()->routeIs('admin.instructors.*') ? 'bg-indigo-600' : '' }}">
                    Instructors
                </a>
                <a href="{{ route('admin.courses.index') }}" class="block px-6 py-3 hover:bg-indigo-600 transition {{ request()->routeIs('admin.courses.*') ? 'bg-indigo-600' : '' }}">
                    Courses
                </a>
                <a href="{{ route('admin.lessons.index') }}" class="block px-6 py-3 hover:bg-indigo-600 transition {{ request()->routeIs('admin.lessons.*') ? 'bg-indigo-600' : '' }}">
                    Lessons
                </a>
                <a href="{{ route('admin.quizzes.index') }}" class="block px-6 py-3 hover:bg-indigo-600 transition {{ request()->routeIs('admin.quizzes.*') ? 'bg-indigo-600' : '' }}">
                    Quizzes
                </a>
                <a href="{{ route('admin.students.index') }}" class="block px-6 py-3 hover:bg-indigo-600 transition {{ request()->routeIs('admin.students.*') ? 'bg-indigo-600' : '' }}">
                    Students
                </a>
                <a href="{{ route('admin.enrollments.index') }}" class="block px-6 py-3 hover:bg-indigo-600 transition {{ request()->routeIs('admin.enrollments.*') ? 'bg-indigo-600' : '' }}">
                    Enrollments
                </a>
                <a href="{{ route('admin.certificates.index') }}" class="block px-6 py-3 hover:bg-indigo-600 transition {{ request()->routeIs('admin.certificates.*') ? 'bg-indigo-600' : '' }}">
                    Certificates
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="mt-6">
                    @csrf
                    <button type="submit" class="w-full text-left px-6 py-3 hover:bg-red-600 transition">
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm">
                <div class="px-8 py-4">
                    <h2 class="text-2xl font-bold text-gray-800">@yield('header', 'Dashboard')</h2>
                </div>
            </header>
            <div class="p-8">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
