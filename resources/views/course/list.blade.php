<x-layouts.app title="Courses">
    <div class="w-full max-w-7xl mx-auto">

        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Courses</h1>
                <p class="text-sm text-gray-500 mt-1">
                    View, search and manage available courses.
                </p>
            </div>

            <a href="{{ route('courses.create') }}"
               class="w-full sm:w-auto px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer text-center">
                Create Course
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 md:p-6">

            <!-- Course Search -->
            <div class="form-group mb-5">
                <label for="course-search" class="block text-sm font-medium text-gray-700 mb-2">
                    Search Courses
                </label>

                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="w-full sm:max-w-sm border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                >
            </div>

            <!-- Courses Table -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[750px] text-sm text-left">

                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Fee</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Difficulty</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Active</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-gray-200">

                        @forelse($courses as $course)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap">{{ $course->id }}</td>
                                <td class="px-4 py-3">{{ $course->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }} weeks</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                                <td class="px-4 py-3">{{ $course->difficulty }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2">

                                        <a href="{{ route('courses.show', $course) }}"
                                           class="px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-center">
                                            View
                                        </a>

                                        <a href="{{ route('courses.edit', $course) }}"
                                           class="px-3 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 text-center">
                                            Edit
                                        </a>

                                        <form action="{{ route('courses.destroy', $course) }}"
                                              method="POST"
                                              class="inline-form"
                                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 cursor-pointer">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let courseController = null;

        async function searchCourses(search) {
            const params = new URLSearchParams({
                search: search
            });

            try {
                // Cancel the previous search request
                if (courseController) {
                    courseController.abort();
                }

                // Create a new AbortController
                courseController = new AbortController();

                // Send the search request
                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    {
                        signal: courseController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load courses.');
                }

                // Convert response into JSON
                const courses = await response.json();

                // Display a message if no courses are found
                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                // Update the table with matching courses
                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {
                // Ignore requests that were cancelled
                if (error.name === 'AbortError') {
                    return;
                }

                // Display other errors
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-red-600">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;

                console.error(error);
            }
        }

        let searchTimeout;

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 500);
        });

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content') ?? '';

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">${course.id}</td>

                    <td class="px-4 py-3">
                        ${escapeHTML(course.name)}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${course.duration} weeks
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${Number(course.fee).toFixed(2)}
                    </td>

                    <td class="px-4 py-3">
                        ${escapeHTML(course.difficulty)}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${course.is_active ? 'Yes' : 'No'}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">

                            <a href="/courses/${course.id}"
                               class="px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-center">
                                View
                            </a>

                            <a href="/courses/${course.id}/edit"
                               class="px-3 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 text-center">
                                Edit
                            </a>

                            <form action="/courses/${course.id}"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this record?')">

                                <input type="hidden" name="_token" value="${escapeHTML(csrfToken)}" autocomplete="off">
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
    </script>

</x-layouts.app>
