<x-layouts.app title="Login">
    <div class="mx-auto w-full max-w-md py-4 sm:py-10">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="mb-1 text-center text-2xl font-bold text-gray-900">Login</h1>
            <p class="mb-6 text-center text-sm text-gray-500">Sign in to manage courses and students.</p>
            <form method="POST" action="{{ route('login.submit') }}" novalidate>
                @csrf
                <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
                <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />
                <button type="submit" class="mt-2 inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700">Login</button>
            </form>
            <p class="mt-6 text-center text-sm text-gray-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Register</a>
            </p>
        </div>
    </div>
</x-layouts.app>
