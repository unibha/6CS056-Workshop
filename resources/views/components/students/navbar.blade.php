<nav class="bg-teal-900 text-white border-b-4 border-teal-700">

    <div class="max-w-7xl mx-auto px-4 py-5 sm:px-6 lg:px-8
                flex flex-col items-center gap-4
                md:grid md:grid-cols-3">

        <div class="hidden md:block"></div>

        <a href="{{ url('/') }}" class="text-center">

            <span class="block text-2xl sm:text-3xl font-semibold">
                Training Institute
            </span>

            <span class="block text-sm text-teal-200 mt-1">
                Student & Course Management
            </span>

        </a>

        <div class="flex flex-wrap items-center justify-center
                    md:justify-end gap-2 text-sm">

            @guest

                <a href="{{ route('register') }}"
                   class="px-4 py-2 rounded-md transition
                   {{ request()->routeIs('register') ? 'bg-teal-700 font-semibold' : 'hover:bg-teal-800' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-4 py-2 rounded-md transition
                   {{ request()->routeIs('login') ? 'bg-teal-700 font-semibold' : 'hover:bg-teal-800' }}">
                    Login
                </a>

            @endguest

            @auth

                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md transition
                   {{ request()->routeIs('students.*') ? 'bg-teal-700 font-semibold' : 'hover:bg-teal-800' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md transition
                   {{ request()->routeIs('courses.*') ? 'bg-teal-700 font-semibold' : 'hover:bg-teal-800' }}">
                    Courses
                </a>

                <form method="POST"
                      action="{{ route('logout') }}"
                      class="inline">

                    @csrf

                    <button type="submit"
                            class="px-3 py-2 rounded-md border
                                   border-teal-600 cursor-pointer
                                   hover:bg-teal-800 transition">
                        Log Out
                    </button>

                </form>

            @endauth

        </div>

    </div>

</nav>