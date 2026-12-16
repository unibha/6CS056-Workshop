<x-layouts.app title="Login">

    <div class="min-h-[65vh] flex items-center justify-center py-6">

        <div class="w-full max-w-lg bg-white border
                    border-stone-200 border-t-4 border-t-teal-800
                    rounded-lg shadow-sm p-6 sm:p-10">

            <h1 class="text-3xl font-semibold text-teal-900 text-center mb-2">
                Login
            </h1>

            <p class="text-base text-stone-500 text-center mb-8">
                Welcome to Training Institute
            </p>

            <form method="POST" action="/login" class="space-y-5">

                @csrf

                <x-form-input
                    name="email"
                    label="Email"
                    type="email"
                    required
                />

                <x-form-input
                    name="password"
                    label="Password"
                    type="password"
                    required
                />

                <button type="submit"
                        class="w-full bg-blue-700 text-white
                               px-4 py-3 rounded-md font-medium
                               cursor-pointer hover:bg-blue-800
                               transition-colors">
                    Login
                </button>

            </form>

            <p class="mt-6 text-center text-sm text-stone-600">
                Don't have an account?

                <a href="/register"
                   class="text-teal-800 font-semibold hover:underline">
                    Register here
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>