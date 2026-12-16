<x-layouts.app title="Course Details">

    <div class="w-full max-w-3xl mx-auto">

        <h1 class="text-2xl font-semibold text-teal-900 mb-2">
            Course Details
        </h1>

        <p class="text-sm text-stone-500 mb-6">
            View detailed information about the course.
        </p>

        <div class="bg-white border border-stone-200
                    border-t-4 border-t-teal-800
                    rounded-lg shadow-sm p-4 sm:p-6 lg:p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-stone-500">ID</p>
                    <p class="mt-1 font-semibold text-stone-800">
                        {{ $course->id }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Name</p>
                    <p class="mt-1 font-semibold text-stone-800">
                        {{ $course->name }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm text-stone-500">Description</p>
                    <p class="mt-1 text-stone-800 break-words">
                        {{ $course->description }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Duration</p>
                    <p class="mt-1 font-semibold text-stone-800">
                        {{ $course->duration }} weeks
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Fee</p>
                    <p class="mt-1 font-semibold text-stone-800">
                        {{ number_format($course->fee, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500">Difficulty</p>
                    <p class="mt-1 font-semibold text-stone-800">
                        {{ $course->difficulty }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-stone-500 mb-2">Active</p>

                    <span class="px-3 py-1 rounded-md text-sm font-medium
                        {{ $course->is_active
                            ? 'bg-green-100 text-green-800'
                            : 'bg-stone-100 text-stone-600' }}">

                        {{ $course->is_active ? 'Yes' : 'No' }}

                    </span>
                </div>

            </div>

            <div class="mt-8 pt-6 border-t border-stone-200
                        flex flex-col sm:flex-row gap-3">

                <a href="{{ route('courses.edit', $course) }}"
                   class="bg-blue-700 text-white px-5 py-2.5
                          rounded-md font-medium text-center
                          hover:bg-blue-800 transition-colors">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                   class="bg-stone-100 text-stone-700 px-5 py-2.5
                          rounded-md font-medium text-center
                          hover:bg-stone-200 transition-colors">
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>