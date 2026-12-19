<nav class="bg-gray-900 text-white shadow">
    <div class="mx-auto flex w-full flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:max-w-6xl lg:px-8">
        <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-white">Training Institute</a>
        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-gray-700 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">Courses</a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-gray-700 hover:text-white {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">Students</a>
                <span class="px-3 py-2 text-sm text-gray-400">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-300 transition-colors hover:bg-gray-700 hover:text-white">Log Out</button>
                </form>
            @else
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-gray-700 hover:text-white {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">Register</a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-gray-700 hover:text-white {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">Login</a>
            @endauth
        </div>
    </div>
</nav>
