<x-layouts.app title="Home">
    <h1>Welcome to the Training Institute</h1>

    @auth
        <a href="{{ route('courses.index') }}" class="btn">Courses</a>
        <a href="{{ route('students.index') }}" class="btn">Students</a>
    @else
        <a href="{{ route('login') }}" class="btn">Login</a>
        <a href="{{ route('register') }}" class="btn">Register</a>
    @endauth
</x-layouts.app>
