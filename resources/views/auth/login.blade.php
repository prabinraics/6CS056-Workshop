<x-layouts.app title="Login">
    <div class="auth-card">
        <h1>Login</h1>
        <form method="POST" action="{{ route('login.submit') }}" novalidate>
            @csrf
            <x-form-input name="email" label="Email" type="email" autocomplete="email" required />
            <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />
            <button type="submit" class="btn">Login</button>
        </form>
    </div>
</x-layouts.app>
