<x-layouts.app title="Students">

    <div class="flex flex-col gap-4 mb-6
                sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-semibold text-teal-900">
                Students
            </h1>

            <p class="mt-1 text-sm text-stone-500">
                View and manage registered students.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="bg-blue-700 text-white px-5 py-2.5
                  rounded-md text-sm font-medium text-center
                  hover:bg-blue-800 transition-colors">
            Create Student
        </a>

    </div>

    <div class="mb-6">

        <label for="student-search"
               class="block mb-2 text-sm font-semibold text-stone-700">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="w-full sm:max-w-sm px-4 py-2.5
                   bg-white border border-stone-300
                   rounded-md text-sm
                   focus:outline-none focus:border-teal-600
                   focus:ring-2 focus:ring-teal-100"
        >

    </div>

    <div class="bg-white border border-stone-200
                rounded-lg shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-sm text-left">

                <thead class="bg-stone-100 text-stone-700
                              border-b border-stone-200">

                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>

                </thead>

                <tbody id="student-table-body">
                </tbody>

            </table>

        </div>

    </div>

    <div id="student-pagination"
         class="mt-6 flex flex-wrap gap-3
                items-center justify-center sm:justify-end">

        <button type="button"
                id="student-previous"
                class="bg-blue-700 text-white px-4 py-2
                       rounded-md text-sm font-medium
                       cursor-pointer hover:bg-blue-800
                       disabled:bg-stone-200
                       disabled:text-stone-500
                       disabled:cursor-not-allowed"
                disabled>
            Previous
        </button>

        <span id="student-page"
              class="text-sm font-medium text-stone-600">
            Page 1
        </span>

        <button type="button"
                id="student-next"
                class="bg-blue-700 text-white px-4 py-2
                       rounded-md text-sm font-medium
                       cursor-pointer hover:bg-blue-800
                       disabled:bg-stone-200
                       disabled:text-stone-500
                       disabled:cursor-not-allowed"
                disabled>
            Next
        </button>

    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let searchTimeout;

        const studentSearch = document.querySelector('#student-search');
        const studentTable = document.querySelector('#student-table-body');

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        async function loadStudents(page = 1) {

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams({
                search: studentSearch.value,
                page: page
            });

            try {
                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        signal: studentController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students');
                }

                const data = await response.json();

                studentTable.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                studentTable.innerHTML =
                    '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Unable to load students. Please try again.</td></tr>';
            }
        }

        function renderStudents(data) {

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5"
                            class="px-4 py-6 text-center text-stone-500">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            const csrfToken = @json(csrf_token());

            return data.students.map(student => {

                const id = Number(student.id);

                return `
                    <tr class="border-b border-stone-200
                               hover:bg-stone-50">

                        <td class="px-4 py-4">
                            ${id}
                        </td>

                        <td class="px-4 py-4 font-medium text-stone-800">
                            ${escapeHtml(student.name)}
                        </td>

                        <td class="px-4 py-4">
                            ${escapeHtml(student.email)}
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap">
                            ${escapeHtml(student.phone)}
                        </td>

                        <td class="px-4 py-4 whitespace-nowrap">

                            <div class="flex items-center gap-2">

                                <a href="/students/${id}"
                                   class="px-3 py-2 rounded-md
                                          bg-blue-50 text-blue-700
                                          hover:bg-blue-100">
                                    View
                                </a>

                                <a href="/students/${id}/edit"
                                   class="px-3 py-2 rounded-md
                                          bg-amber-50 text-amber-800
                                          hover:bg-amber-100">
                                    Edit
                                </a>

                                <form action="/students/${id}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this record?')">

                                    <input type="hidden"
                                           name="_token"
                                           value="${csrfToken}">

                                    <input type="hidden"
                                           name="_method"
                                           value="DELETE">

                                    <button type="submit"
                                            class="bg-red-50 text-red-700
                                                   border border-red-200
                                                   px-4 py-2 rounded-md
                                                   text-sm font-medium
                                                   cursor-pointer
                                                   hover:bg-red-100">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>
                `;
            }).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {

            document.querySelector('#student-previous').disabled =
                currentPage <= 1;

            document.querySelector('#student-next').disabled =
                currentPage >= lastPage;

            document.querySelector('#student-page').textContent =
                `Page ${currentPage} of ${lastPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next')
            .addEventListener('click', function () {

                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

        document.querySelector('#student-previous')
            .addEventListener('click', function () {

                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

        studentSearch.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            if (studentController) {
                studentController.abort();
            }

            searchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });

    </script>

</x-layouts.app>