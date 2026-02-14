@extends('layouts.app')

@section('content')
<section class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">Transform Your Future with Online Learning</h1>
        <p class="text-xl md:text-2xl mb-8 text-indigo-100">Join thousands of students learning from expert instructors worldwide</p>
        <div class="flex justify-center space-x-4">
            <a href="#courses" class="bg-white text-indigo-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-indigo-50 transition transform hover:scale-105">Browse Courses</a>
            <a href="{{ route('admin.login') }}" class="bg-indigo-800 text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-indigo-900 transition transform hover:scale-105">Get Started</a>
        </div>
    </div>
</section>

<section class="py-16 max-w-7xl mx-auto px-4">
    <h2 class="text-4xl font-bold text-center mb-12">Why Choose LearnHub?</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition">
            <div class="text-indigo-600 text-5xl mb-4">📚</div>
            <h3 class="text-2xl font-bold mb-4">Expert Instructors</h3>
            <p class="text-gray-600">Learn from industry professionals with years of real-world experience in their fields.</p>
        </div>
        <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition">
            <div class="text-purple-600 text-5xl mb-4">🎓</div>
            <h3 class="text-2xl font-bold mb-4">Earn Certificates</h3>
            <p class="text-gray-600">Complete courses and earn certificates to showcase your skills to employers.</p>
        </div>
        <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition">
            <div class="text-pink-600 text-5xl mb-4">⚡</div>
            <h3 class="text-2xl font-bold mb-4">Learn at Your Pace</h3>
            <p class="text-gray-600">Access courses anytime, anywhere. Study at your own pace and track your progress.</p>
        </div>
    </div>
</section>

<section id="courses" class="bg-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">Popular Courses</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="h-48 bg-gradient-to-r from-blue-500 to-blue-600"></div>
                <div class="p-6">
                    <span class="text-blue-600 text-sm font-semibold">Web Development</span>
                    <h3 class="text-xl font-bold mt-2 mb-3">Complete Web Development Bootcamp</h3>
                    <p class="text-gray-600 mb-4">Master HTML, CSS, JavaScript, and modern frameworks</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-indigo-600">$99.99</span>
                        <span class="text-gray-500">40 hours</span>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="h-48 bg-gradient-to-r from-green-500 to-green-600"></div>
                <div class="p-6">
                    <span class="text-green-600 text-sm font-semibold">Data Science</span>
                    <h3 class="text-xl font-bold mt-2 mb-3">Data Science and Machine Learning</h3>
                    <p class="text-gray-600 mb-4">Learn Python, statistics, and ML algorithms</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-indigo-600">$149.99</span>
                        <span class="text-gray-500">60 hours</span>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <div class="h-48 bg-gradient-to-r from-purple-500 to-purple-600"></div>
                <div class="p-6">
                    <span class="text-purple-600 text-sm font-semibold">Mobile Development</span>
                    <h3 class="text-xl font-bold mt-2 mb-3">iOS and Android App Development</h3>
                    <p class="text-gray-600 mb-4">Build cross-platform mobile apps with React Native</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-indigo-600">$129.99</span>
                        <span class="text-gray-500">50 hours</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 max-w-7xl mx-auto px-4">
    <h2 class="text-4xl font-bold text-center mb-12">What Our Students Say</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold">JD</div>
                <div class="ml-4">
                    <h4 class="font-bold">John Doe</h4>
                    <p class="text-sm text-gray-500">Web Developer</p>
                </div>
            </div>
            <p class="text-gray-600 italic">"LearnHub completely transformed my career. The courses are comprehensive and the instructors are top-notch!"</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold">SM</div>
                <div class="ml-4">
                    <h4 class="font-bold">Sarah Miller</h4>
                    <p class="text-sm text-gray-500">Data Analyst</p>
                </div>
            </div>
            <p class="text-gray-600 italic">"The flexibility to learn at my own pace while working full-time was exactly what I needed. Highly recommended!"</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-pink-600 rounded-full flex items-center justify-center text-white font-bold">MC</div>
                <div class="ml-4">
                    <h4 class="font-bold">Michael Chen</h4>
                    <p class="text-sm text-gray-500">Mobile Developer</p>
                </div>
            </div>
            <p class="text-gray-600 italic">"Earned my certificate in mobile development and landed my dream job within 3 months. Thank you LearnHub!"</p>
        </div>
    </div>
</section>

<section class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-6">Ready to Start Your Learning Journey?</h2>
        <p class="text-xl mb-8">Join thousands of students already learning on LearnHub</p>
        <a href="{{ route('admin.login') }}" class="bg-white text-indigo-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-indigo-50 transition transform hover:scale-105 inline-block">Sign Up Now</a>
    </div>
</section>
@endsection
