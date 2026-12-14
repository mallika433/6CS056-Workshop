<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto py-4 md:py-8">
        <div class="auth-container bg-white border border-gray-200 rounded-lg shadow-sm p-6 md:p-8">
            <h1 class="text-2xl font-bold text-gray-800 text-center mb-6">
                Register
            </h1>

            @if ($errors->any())
                <div class="alert alert-error p-4 rounded-lg border border-red-200 bg-red-50 text-red-700 mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="auth-form space-y-4">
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

                <button type="submit"
                    class="btn w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer">
                    Register
                </button>
            </form>

            <p class="auth-link text-sm text-center text-gray-600 mt-6">
                Already have an account?
                <a href="{{ route('login') }}"
                   class="text-blue-600 hover:text-blue-800 font-medium underline">
                    Login here
                </a>
            </p>
        </div>
    </div>
</x-layouts.app>
