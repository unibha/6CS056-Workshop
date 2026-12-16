<x-layouts.app title="Student Details">

    <div class="w-full max-w-3xl mx-auto">

        <h1 class="text-2xl font-semibold text-teal-900 mb-2">
            Student Details
        </h1>

        <p class="text-sm text-stone-500 mb-6">
            View detailed information about the student.
        </p>

        <div class="bg-white border border-stone-200
                    border-t-4 border-t-teal-800
                    rounded-lg shadow-sm p-4 sm:p-6 lg:p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-stone-500">ID</p>
                    <p class="mt-1 font-semibold text-stone-800">
                        {{ $student->id }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Name</p>
                    <p class="mt-1 font-semibold text-stone-800">
                        {{ $student->name }}
                    </p>
                </div>

                <div class="min-w-0">
                    <p class="text-sm text-stone-500">Email</p>
                    <p class="mt-1 font-semibold text-stone-800 break-words">
                        {{ $student->email }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Phone</p>
                    <p class="mt-1 font-semibold text-stone-800">
                        {{ $student->phone }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm text-stone-500">Address</p>
                    <p class="mt-1 text-stone-800 break-words">
                        {{ $student->address }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Date of Birth</p>
                    <p class="mt-1 font-semibold text-stone-800">
                        {{ $student->date_of_birth?->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Age</p>
                    <p class="mt-1 font-semibold text-stone-800">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

            </div>

            <div class="mt-8 pt-6 border-t border-stone-200
                        flex flex-col sm:flex-row gap-3">

                <a href="{{ route('students.edit', $student) }}"
                   class="bg-blue-700 text-white px-5 py-2.5
                          rounded-md font-medium text-center
                          hover:bg-blue-800 transition-colors">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                   class="bg-stone-100 text-stone-700 px-5 py-2.5
                          rounded-md font-medium text-center
                          hover:bg-stone-200 transition-colors">
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>