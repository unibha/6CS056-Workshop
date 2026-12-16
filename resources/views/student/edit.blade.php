<x-layouts.app title="Edit Student">

    <div class="w-full max-w-2xl mx-auto bg-white
                border border-stone-200 border-t-4
                border-t-teal-800 rounded-lg
                shadow-sm p-4 sm:p-6 lg:p-8">

        <h1 class="text-2xl font-semibold text-teal-900 mb-6">
            Edit Student
        </h1>

        <form action="{{ route('students.update', $student) }}"
              method="POST"
              class="space-y-4">

            @csrf
            @method('PUT')

            <x-students.form :student="$student" />

            <div class="flex flex-col sm:flex-row gap-3 mt-6">

                <button type="submit"
                        class="bg-blue-700 text-white px-5 py-2.5
                               rounded-md font-medium cursor-pointer
                               hover:bg-blue-800 transition-colors">
                    Update Student
                </button>

                <a href="{{ route('students.show', $student) }}"
                   class="bg-stone-100 text-stone-700 px-5 py-2.5
                          rounded-md font-medium text-center
                          hover:bg-stone-200 transition-colors">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>