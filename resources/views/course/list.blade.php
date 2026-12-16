<x-layouts.app title="Courses">

    <div class="flex flex-col gap-4 mb-6
                sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-semibold text-teal-900">
                Courses
            </h1>

            <p class="mt-1 text-sm text-stone-500">
                View and manage available training courses.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="bg-blue-700 text-white px-5 py-2.5
                  rounded-md text-sm font-medium text-center
                  hover:bg-blue-800 transition-colors">
            Add Course
        </a>

    </div>

    <div class="bg-white border border-stone-200
                rounded-lg shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-sm text-left">

                <thead class="bg-stone-100 text-stone-700
                              border-b border-stone-200">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($courses as $course)

                        <tr class="border-b border-stone-200
                                   hover:bg-stone-50">

                            <td class="px-4 py-4 font-medium text-stone-800">
                                {{ $course->name }}
                            </td>

                            <td class="px-4 py-4 whitespace-nowrap">
                                {{ $course->duration }} weeks
                            </td>

                            <td class="px-4 py-4 whitespace-nowrap">
                                {{ number_format($course->fee, 2) }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </td>

                            <td class="px-4 py-4 whitespace-nowrap">

                                <div class="flex items-center gap-2">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="px-3 py-2 rounded-md
                                              bg-blue-50 text-blue-700
                                              hover:bg-blue-100">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="px-3 py-2 rounded-md
                                              bg-amber-50 text-amber-800
                                              hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <x-delete-form
                                        :action="route('courses.destroy', $course)"
                                    />

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.app>