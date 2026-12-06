<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" disabled>Next</button>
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
                return '<tr><td colspan="5">No students found.</td></tr>';
            }

            return data.students.map(student => {
                const studentId = escapeHtml(student.id);

                return `
                    <tr>
                        <td>${studentId}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="${escapeHtml(studentUrl(studentShowUrlTemplate, student.id))}">View</a>
                            <a href="${escapeHtml(studentUrl(studentEditUrlTemplate, student.id))}">Edit</a>
                            <form action="${escapeHtml(studentUrl(studentDestroyUrlTemplate, student.id))}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(studentCsrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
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
                    studentTableBody.innerHTML = '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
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
