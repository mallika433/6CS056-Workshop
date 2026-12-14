<x-layouts.app title="Edit Course">
    <div class="w-full max-w-2xl mx-auto bg-white p-6 md:p-8 border border-gray-200 rounded-lg shadow-sm">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Edit Course
        </h1>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            @include('course._form')

            <div class="flex flex-col sm:flex-row gap-3 pt-4">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer">
                    Update Course
                </button>

                <a href="{{ route('courses.show', $course) }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 text-center">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</x-layouts.app>
