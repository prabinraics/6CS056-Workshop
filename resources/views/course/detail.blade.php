<x-layouts.app title="Course Details">
    <div class="mx-auto w-full max-w-3xl">
        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
                <p class="mt-1 text-sm text-gray-500">{{ $course->name }}</p>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row">
                <a href="{{ route('courses.edit', $course) }}" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700">Edit Course</a>
                <a href="{{ route('courses.index') }}" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100">Back to Courses</a>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <dl class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">ID</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $course->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Name</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $course->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Owner</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $course->user->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Duration</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Fee</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Difficulty</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Active</dt>
                    <dd class="mt-1">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">{{ $course->is_active ? 'Yes' : 'No' }}</span>
                    </dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Description</dt>
                    <dd class="mt-1 text-gray-900">{{ $course->description }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts.app>
