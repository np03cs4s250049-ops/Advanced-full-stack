<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group">
        <label for="course-search">Search courses by name</label>
        <input id="course-search" type="search" placeholder="Start typing a course name...">
    </div>

    <table>
        <thead>
            <tr><th>ID</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Active</th><th>Actions</th></tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td><td>{{ $course->name }}</td><td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td><td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td><a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" /></td>
                </tr>
            @empty
                <tr><td colspan="7">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <script>
    const courseSearch = document.getElementById('course-search');
    const courseResults = document.getElementById('course-results');
    let courseTimer;
    let courseController;

    courseSearch.addEventListener('input', () => {
        clearTimeout(courseTimer);
        courseTimer = setTimeout(loadCourses, 300);
    });

    async function loadCourses() {
        if (courseController) courseController.abort();
        courseController = new AbortController();
        courseResults.innerHTML = '<tr><td colspan="7">Searching...</td></tr>';

        try {
            const response = await fetch(@json(route('courses.search')) + '?q=' + encodeURIComponent(courseSearch.value), {
                headers: { 'Accept': 'application/json' },
                signal: courseController.signal
            });
            if (!response.ok) throw new Error('Search request failed');
            const courses = await response.json();
            courseResults.innerHTML = '';

            if (courses.length === 0) {
                courseResults.innerHTML = '<tr><td colspan="7">No courses found.</td></tr>';
                return;
            }

            courses.forEach(course => {
                const row = document.createElement('tr');
                row.innerHTML = `<td>${course.id}</td><td>${escapeHtml(course.name)}</td>
                    <td>${course.duration} weeks</td><td>${course.fee}</td><td>${course.difficulty}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td><a href="${course.show_url}">View</a> <a href="${course.edit_url}">Edit</a>
                    <form method="POST" action="${course.delete_url}" style="display:inline">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit">Delete</button></form></td>`;
                courseResults.appendChild(row);
            });
        } catch (error) {
            if (error.name !== 'AbortError') courseResults.innerHTML = '<tr><td colspan="7">Unable to load courses. Please try again.</td></tr>';
        }
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
    }
    </script>
</x-layouts.app>