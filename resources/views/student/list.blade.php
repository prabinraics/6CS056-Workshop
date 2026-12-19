<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">View and manage student records and contact details.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700">+ Create Student</a>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Loading students...</td></tr>
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-2 border-t border-gray-200 px-4 py-3">
            <button type="button" id="student-previous" disabled class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <button type="button" id="student-next" disabled class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
        </div>
    </div>

    <script>
        const studentDataUrl = @json(route('students.data'));
        const studentShowUrlTemplate = @json(route('students.show', ['student' => '__STUDENT_ID__']));
        const studentEditUrlTemplate = @json(route('students.edit', ['student' => '__STUDENT_ID__']));
        const studentDestroyUrlTemplate = @json(route('students.destroy', ['student' => '__STUDENT_ID__']));
        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearchInput = document.querySelector('#student-search');
        const studentCsrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function studentUrl(template, id) {
            return template.replace('__STUDENT_ID__', encodeURIComponent(String(id)));
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No students found.</td></tr>';
            }

            return data.students.map(student => {
                const studentId = escapeHtml(student.id);

                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500">${studentId}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1 whitespace-nowrap">
                                <a href="${escapeHtml(studentUrl(studentShowUrlTemplate, student.id))}" class="rounded-md px-2 py-1 text-sm font-medium text-blue-600 transition-colors hover:bg-blue-50">View</a>
                                <a href="${escapeHtml(studentUrl(studentEditUrlTemplate, student.id))}" class="rounded-md px-2 py-1 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100">Edit</a>
                                <form action="${escapeHtml(studentUrl(studentDestroyUrlTemplate, student.id))}" method="POST" class="inline-flex" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${escapeHtml(studentCsrfToken)}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="cursor-pointer rounded-md px-2 py-1 text-sm font-medium text-red-600 transition-colors hover:bg-red-50">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
            pageLabel.textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            const controller = new AbortController();
            studentController = controller;
            const params = new URLSearchParams({
                search: studentSearchInput.value.trim(),
                page: String(page)
            });
            const url = `${studentDataUrl}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}`);
                }

                const data = await response.json();

                if (controller.signal.aborted || studentController !== controller) {
                    return;
                }

                if (
                    !Array.isArray(data.students)
                    || !Number.isInteger(data.current_page)
                    || !Number.isInteger(data.last_page)
                    || data.last_page < 1
                ) {
                    throw new Error('Student request returned an invalid response');
                }

                currentStudentPage = Math.min(Math.max(data.current_page, 1), data.last_page);
                lastStudentPage = Math.max(data.last_page, 1);
                studentTableBody.innerHTML = renderStudents(data);
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError' || controller.signal.aborted) {
                    return;
                }

                if (studentController === controller) {
                    studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-red-600">Unable to load students. Please try again.</td></tr>';
                }
            } finally {
                if (studentController === controller) {
                    studentController = null;
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            if (studentController) {
                studentController.abort();
            }

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>
