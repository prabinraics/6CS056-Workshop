<x-layouts.app title="Student Details">
    <div class="mx-auto w-full max-w-3xl">
        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
                <p class="mt-1 text-sm text-gray-500">{{ $student->name }}</p>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row">
                <a href="{{ route('students.edit', $student) }}" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700">Edit Student</a>
                <a href="{{ route('students.index') }}" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100">Back to Students</a>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <dl class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">ID</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $student->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Name</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $student->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Email</dt>
                    <dd class="mt-1 break-all font-semibold text-gray-900">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Phone</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Age</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Address</dt>
                    <dd class="mt-1 text-gray-900">{{ $student->address }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts.app>
