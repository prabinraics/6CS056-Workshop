@php($isAdmin = auth()->user()->isAdmin())

<x-layouts.app :title="$isAdmin ? 'All Courses' : 'My Courses'">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $isAdmin ? 'All Courses' : 'My Courses' }}</h1>
            <p class="mt-1 text-sm text-gray-500">{{ $isAdmin ? 'View and manage every course in the institute.' : 'View and manage the courses you have created.' }}</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700">+ Create Course</a>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        @if($isAdmin)
                            <th class="px-4 py-3 font-semibold">Owner</th>
                        @endif
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-500">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            @if($isAdmin)
                                <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->user->name ?? 'N/A' }}</td>
                            @endif
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ number_format((float) $course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">{{ $course->is_active ? 'Yes' : 'No' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1 whitespace-nowrap">
                                    <a href="{{ route('courses.show', $course) }}" class="rounded-md px-2 py-1 text-sm font-medium text-blue-600 transition-colors hover:bg-blue-50">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="rounded-md px-2 py-1 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 8 : 7 }}" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const courseSearchUrl = @json(route('courses.search'));
        const courseShowUrlTemplate = @json(route('courses.show', ['course' => '__COURSE_ID__']));
        const courseEditUrlTemplate = @json(route('courses.edit', ['course' => '__COURSE_ID__']));
        const courseDestroyUrlTemplate = @json(route('courses.destroy', ['course' => '__COURSE_ID__']));
        const isAdmin = @json($isAdmin);
        const courseFeeFormatter = new Intl.NumberFormat('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let courseController = null;
        let courseSearchTimeout;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function courseUrl(template, id) {
            return template.replace('__COURSE_ID__', encodeURIComponent(String(id)));
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const courseId = escapeHtml(course.id);
            const ownerColumn = isAdmin
                ? `<td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(course.owner ?? 'N/A')}</td>`
                : '';
            const activeBadge = course.is_active
                ? '<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium bg-green-100 text-green-800">Yes</span>'
                : '<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium bg-gray-100 text-gray-700">No</span>';

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-500">${courseId}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    ${ownerColumn}
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(courseFeeFormatter.format(Number(course.fee)))}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">${activeBadge}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-1 whitespace-nowrap">
                            <a href="${escapeHtml(courseUrl(courseShowUrlTemplate, course.id))}" class="rounded-md px-2 py-1 text-sm font-medium text-blue-600 transition-colors hover:bg-blue-50">View</a>
                            <a href="${escapeHtml(courseUrl(courseEditUrlTemplate, course.id))}" class="rounded-md px-2 py-1 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100">Edit</a>
                            <form action="${escapeHtml(courseUrl(courseDestroyUrlTemplate, course.id))}" method="POST" class="inline-flex" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md px-2 py-1 text-sm font-medium text-red-600 transition-colors hover:bg-red-50">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            const controller = new AbortController();
            courseController = controller;
            const url = new URL(courseSearchUrl, window.location.origin);
            url.search = new URLSearchParams({ search }).toString();

            try {
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error(`Course search failed with status ${response.status}`);
                }

                const data = await response.json();

                if (controller.signal.aborted || courseController !== controller) {
                    return;
                }

                if (!Array.isArray(data.courses)) {
                    throw new Error('Course search returned an invalid response');
                }

                courseResults.innerHTML = data.courses.length > 0
                    ? data.courses.map(buildTableRow).join('')
                    : `<tr><td colspan="${isAdmin ? 8 : 7}" class="px-4 py-8 text-center text-gray-500">No courses found.</td></tr>`;
            } catch (error) {
                if (error.name === 'AbortError' || controller.signal.aborted) {
                    return;
                }

                if (courseController === controller) {
                    courseResults.innerHTML = `<tr><td colspan="${isAdmin ? 8 : 7}" class="px-4 py-8 text-center text-red-600">Unable to load courses. Please try again.</td></tr>`;
                }
            } finally {
                if (courseController === controller) {
                    courseController = null;
                }
            }
        }

        courseSearchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);

            if (courseController) {
                courseController.abort();
            }

            courseSearchTimeout = setTimeout(() => {
                searchCourses(this.value.trim());
            }, 300);
        });
    </script>
</x-layouts.app>
