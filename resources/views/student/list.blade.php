<x-layouts.app title="Students">
    <div class="w-full max-w-7xl mx-auto">

        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Students</h1>
                <p class="text-sm text-gray-500 mt-1">
                    View, search and manage registered students.
                </p>
            </div>

            <a href="{{ route('students.create') }}"
               class="w-full sm:w-auto px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer text-center">
                Create Student
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">

            <!-- Student Search -->
            <div class="form-group mb-5">
                <label for="student-search" class="block text-sm font-medium text-gray-700 mb-2">
                    Search Students
                </label>

                <input
                    type="search"
                    id="student-search"
                    placeholder="Search by name or email..."
                    class="w-full sm:max-w-sm border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                >
            </div>

            <!-- Students Table -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-sm text-left">

                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body" class="divide-y divide-gray-200">
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                Loading students...
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <!-- Pagination Controls -->
            <div id="student-pagination" class="pagination flex flex-col sm:flex-row items-center justify-between gap-3 mt-5">

                <button type="button" id="student-previous" disabled
                    class="w-full sm:w-auto px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                    Previous
                </button>

                <span id="student-page" class="text-sm text-gray-600">
                    Page 1
                </span>

                <button type="button" id="student-next" disabled
                    class="w-full sm:w-auto px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                    Next
                </button>

            </div>
        </div>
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
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                No students found.
                            </td>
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
                        <td colspan="5" class="px-4 py-6 text-center text-red-600">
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
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">${student.id}</td>

                    <td class="px-4 py-3">
                        ${escapeStudentHTML(student.name)}
                    </td>

                    <td class="px-4 py-3">
                        ${escapeStudentHTML(student.email)}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${escapeStudentHTML(student.phone)}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">

                            <a href="/students/${student.id}"
                               class="px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-center">
                                View
                            </a>

                            <a href="/students/${student.id}/edit"
                               class="px-3 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 text-center">
                                Edit
                            </a>

                            <form action="/students/${student.id}"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this record?')">

                                <input type="hidden" name="_token" value="${escapeStudentHTML(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit"
                                    class="px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 cursor-pointer">
                                    Delete
                                </button>
                            </form>

                        </div>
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
