<x-layouts.app title="Create Student">
    <div class="mx-auto w-full max-w-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Create Student</h1>
            <p class="mt-1 text-sm text-gray-500">Fill in the details below to add a new student.</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                <x-students.form :student="new \App\Models\Student()" />
                <div class="mt-6 flex flex-col gap-2 sm:flex-row-reverse">
                    <button type="submit" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700">Create Student</button>
                    <a href="{{ route('students.index') }}" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
