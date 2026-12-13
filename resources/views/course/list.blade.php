<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <div class="course-toolbar">
        <a href="{{ route('courses.create') }}" class="btn">
            Create Course
        </a>

        <div class="course-search">
            <label for="course-search">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
            >
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        &nbsp;
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        &nbsp;
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                            <td colspan="7">No courses found.</td>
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
                        <td colspan="7">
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
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHTML(course.name)}</td>
                    <td>${course.duration} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHTML(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        &nbsp;
                        <a href="/courses/${course.id}/edit">Edit</a>
                        &nbsp;
                        <form action="/courses/${course.id}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHTML(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>

</x-layouts.app>
