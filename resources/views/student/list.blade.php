<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <div class="form-group" style="margin: 20px 0;">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            style="padding: 10px; width: 300px;"
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
        </tbody>
    </table>

    <div id="student-pagination"
         style="margin-top: 20px; display: flex; gap: 15px; align-items: center;">

        <button type="button"
                id="student-previous"
                class="btn"
                disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button"
                id="student-next"
                class="btn"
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
                    '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
            }
        }

        function renderStudents(data) {

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = @json(csrf_token());

            return data.students.map(student => {

                const id = Number(student.id);

                return `
                    <tr>
                        <td>${id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>

                        <td>
                            <a href="/students/${id}">View</a>

                            <a href="/students/${id}/edit">Edit</a>

                            <form action="/students/${id}"
                                  method="POST"
                                  class="inline-form"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">

                                <input type="hidden"
                                       name="_token"
                                       value="${csrfToken}">

                                <input type="hidden"
                                       name="_method"
                                       value="DELETE">

                                <button type="submit" class="btn">
                                    Delete
                                </button>
                            </form>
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