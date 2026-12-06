@php($isAdmin = auth()->user()->isAdmin())

<x-layouts.app :title="$isAdmin ? 'All Courses' : 'My Courses'">
    <h1>{{ $isAdmin ? 'All Courses' : 'My Courses' }}</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                @if($isAdmin)
                    <th>Owner</th>
                @endif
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
                    @if($isAdmin)
                        <td>{{ $course->user->name ?? 'N/A' }}</td>
                    @endif
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format((float) $course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $isAdmin ? 8 : 7 }}">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                ? `<td>${escapeHtml(course.owner ?? 'N/A')}</td>`
                : '';

            return `
                <tr>
                    <td>${courseId}</td>
                    <td>${escapeHtml(course.name)}</td>
                    ${ownerColumn}
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>${escapeHtml(courseFeeFormatter.format(Number(course.fee)))}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="${escapeHtml(courseUrl(courseShowUrlTemplate, course.id))}">View</a>
                        <a href="${escapeHtml(courseUrl(courseEditUrlTemplate, course.id))}">Edit</a>
                        <form action="${escapeHtml(courseUrl(courseDestroyUrlTemplate, course.id))}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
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
                    : `<tr><td colspan="${isAdmin ? 8 : 7}">No courses found.</td></tr>`;
            } catch (error) {
                if (error.name === 'AbortError' || controller.signal.aborted) {
                    return;
                }

                if (courseController === controller) {
                    courseResults.innerHTML = `<tr><td colspan="${isAdmin ? 8 : 7}">Unable to load courses. Please try again.</td></tr>`;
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
