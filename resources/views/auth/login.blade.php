<x-layouts.app title="Login">
    <div class="auth-container">
        <h1>Login</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="auth-form">
            @csrf

            <x-form-input
                label="Email"
                name="email"
                type="email"
                :value="old('email')"
                required
            />

            <x-form-input
                label="Password"
                name="password"
                type="password"
                required
            />

            <button type="submit" class="btn">Login</button>
        </form>

        <p class="auth-link">Don't have an account? <a href="{{ route('register') }}">Register here</a></p>
    </div>
</x-layouts.app>
