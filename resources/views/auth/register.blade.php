<x-layouts.app title="Register">
    <div class="auth-container">
        <h1>Register</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="auth-form">
            @csrf

            <x-form-input
                label="Name"
                name="name"
                type="text"
                :value="old('name')"
                required
            />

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

            <x-form-input
                label="Confirm Password"
                name="password_confirmation"
                type="password"
                required
            />

            <button type="submit" class="btn">Register</button>
        </form>

        <p class="auth-link">Already have an account? <a href="{{ route('login') }}">Login here</a></p>
    </div>
</x-layouts.app>
