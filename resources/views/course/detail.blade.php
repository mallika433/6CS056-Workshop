<x-layouts.app title="Course Details">

    <div class="w-full max-w-4xl mx-auto">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Course Details
        </h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 md:p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-gray-500 mb-1">ID</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $course->id }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Name</p>
                    <p class="text-lg font-semibold text-gray-900 break-words">{{ $course->name }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500 mb-1">Description</p>
                    <p class="text-gray-900 break-words">{{ $course->description ?? '—' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Duration</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $course->duration }} weeks</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Fee</p>
                    <p class="text-lg font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Difficulty</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $course->difficulty }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-1">Active</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</p>
                </div>

            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

                <a href="{{ route('courses.edit', $course) }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-center">
                    Edit Course
                </a>

                <form action="{{ route('courses.destroy', $course) }}"
                      method="POST"
                      class="w-full sm:w-auto"
                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 cursor-pointer text-center">
                        Delete
                    </button>
                </form>

                <a href="{{ route('courses.index') }}"
                   class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 text-center">
                    Back to Courses
                </a>

            </div>

        </div>
    </div>

</x-layouts.app>
