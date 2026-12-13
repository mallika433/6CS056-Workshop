<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <!-- Student Search -->
    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name or email..."
        >
    </div>

    <!-- Students Table -->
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
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <!-- Pagination Controls -->
    <div id="student-pagination" class="pagination">
        <button type="button" id="student-previous" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" disabled>
            Next
        </button>
    </div>

    <script>
        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const studentPageLabel = document.querySelector('#student-page');

        let currentStudentPage = 1;
        let lastStudentPage = 1;

        let studentController = null;

        async function loadStudents() {
            const params = new URLSearchParams({
                search: studentSearch.value,
                page: currentStudentPage
            });

            try {
                // Cancel the previous request
                if (studentController) {
                    studentController.abort();
                }

                // Create a new controller
                studentController = new AbortController();

                // Send request to Laravel
                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        signal: studentController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Display students
                if (data.students.length === 0) {
                    studentTableBody.innerHTML = `
                        <tr>
                            <td colspan="5">No students found.</td>
                        </tr>
                    `;
                } else {
                    studentTableBody.innerHTML = data.students
                        .map(student => buildStudentRow(student))
                        .join('');
                }

                // Update pagination
                studentPageLabel.textContent =
                    `Page ${currentStudentPage}`;

                previousButton.disabled = currentStudentPage <= 1;
                nextButton.disabled = currentStudentPage >= lastStudentPage;

            } catch (error) {
                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                // Handle other errors
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;

                console.error(error);
            }
        }



        function buildStudentRow(student) {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content') ?? '';

            return `
                <tr>
                    <td>${student.id}</td>
                    <td>${escapeStudentHTML(student.name)}</td>
                    <td>${escapeStudentHTML(student.email)}</td>
                    <td>${escapeStudentHTML(student.phone)}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        &nbsp;
                        <a href="/students/${student.id}/edit">Edit</a>
                        &nbsp;
                        <form action="/students/${student.id}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token" value="${escapeStudentHTML(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }


        function escapeStudentHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        // Load the first page
        loadStudents();

        // Previous page
        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                currentStudentPage--;
                loadStudents();
            }
        });

        // Next page
        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                currentStudentPage++;
                loadStudents();
            }
        });

        let studentSearchTimeout;

        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                currentStudentPage = 1;
                loadStudents();
            }, 500);
        });

    </script>

</x-layouts.app>
