<x-layouts.app title="Home">
    <div class="mx-auto max-w-3xl py-8 text-center sm:py-16">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Welcome to the Training Institute</h1>
        <p class="mt-4 text-base text-gray-600 sm:text-lg">Manage courses and students in one place.</p>

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            @auth
                <a href="{{ route('courses.index') }}" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md bg-blue-600 px-6 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700">Courses</a>
                <a href="{{ route('students.index') }}" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md border border-gray-300 bg-white px-6 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100">Students</a>
            @else
                <a href="{{ route('login') }}" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md bg-blue-600 px-6 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700">Login</a>
                <a href="{{ route('register') }}" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md border border-gray-300 bg-white px-6 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100">Register</a>
            @endauth
        </div>
    </div>
</x-layouts.app>
