<x-layouts.app title="Register">
    <div class="mx-auto w-full max-w-md py-4 sm:py-10">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="mb-1 text-center text-2xl font-bold text-gray-900">Register</h1>
            <p class="mb-6 text-center text-sm text-gray-500">Create an account to get started.</p>
            <form method="POST" action="{{ route('register.submit') }}" novalidate>
                @csrf
                <x-form-input name="name" label="Name" autocomplete="name" required />
                <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
                <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" autocomplete="new-password" required />
                <button type="submit" class="mt-2 inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-blue-700">Register</button>
            </form>
            <p class="mt-6 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Login</a>
            </p>
        </div>
    </div>
</x-layouts.app>
