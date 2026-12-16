<x-layouts.app title="Register">

    <div class="min-h-[65vh] flex items-center justify-center py-6">

        <div class="w-full max-w-md bg-white border
                    border-stone-200 border-t-4 border-t-teal-800
                    rounded-lg shadow-sm p-6 sm:p-8">

            <h1 class="text-2xl font-semibold text-teal-900 text-center mb-2">
                Register
            </h1>

            <p class="text-sm text-stone-500 text-center mb-6">
                Create your Training Institute account
            </p>

            <form method="POST" action="/register" class="space-y-4">

                @csrf

                <x-form-input
                    name="name"
                    label="Name"
                    type="text"
                    required
                />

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

                <x-form-input
                    name="password_confirmation"
                    label="Confirm Password"
                    type="password"
                    required
                />

                <button type="submit"
                        class="w-full bg-blue-700 text-white
                               px-4 py-3 rounded-md font-medium
                               cursor-pointer hover:bg-blue-800
                               transition-colors">
                    Register
                </button>

            </form>

            <p class="mt-6 text-center text-sm text-stone-600">
                Already have an account?

                <a href="/login"
                   class="text-teal-800 font-semibold hover:underline">
                    Login here
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>