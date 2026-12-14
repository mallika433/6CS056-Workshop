<nav class="navbar bg-gray-900 text-white flex flex-col md:flex-row items-center justify-between px-4 py-4 gap-4">

    <a href="{{ url('/') }}" class="brand text-2xl font-bold">
        Training Institute
    </a>

    <div class="flex flex-col md:flex-row items-center gap-3 w-full md:w-auto">

        @auth
            <a href="{{ route('students.index') }}"
               class="w-full md:w-auto text-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'active bg-gray-700 font-semibold' : '' }}">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
               class="w-full md:w-auto text-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'active bg-gray-700 font-semibold' : '' }}">
                Courses
            </a>

            <form action="{{ route('logout') }}" method="POST" class="w-full md:w-auto">
                @csrf
                <button type="submit" class="w-full md:w-auto px-4 py-2 rounded bg-gray-700 hover:bg-gray-600 text-white cursor-pointer">
                    Log Out
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}"
               class="w-full md:w-auto text-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('register') ? 'active bg-gray-700 font-semibold' : '' }}">
                Register
            </a>

            <a href="{{ route('login') }}"
               class="w-full md:w-auto text-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('login') ? 'active bg-gray-700 font-semibold' : '' }}">
                Login
            </a>
        @endguest

    </div>
</nav>
