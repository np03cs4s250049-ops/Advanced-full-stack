<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search students by name, email or phone</label>
        <input id="student-search" type="search" placeholder="Search students...">
    </div>

    <table>
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody id="student-results"></tbody>
    </table>
    <p id="student-page-info">Loading students...</p>
    <button id="previous-page" type="button" disabled>Previous</button>
    <button id="next-page" type="button" disabled>Next</button>

    <script>
    const studentSearch = document.getElementById('student-search');
    const studentResults = document.getElementById('student-results');
    const pageInfo = document.getElementById('student-page-info');
    const previousButton = document.getElementById('previous-page');
    const nextButton = document.getElementById('next-page');
    let currentPage = 1;
    let searchTimer;
    let requestController;

    studentSearch.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            currentPage = 1;
            loadStudents();
        }, 300);
    });

    previousButton.addEventListener('click', () => {
        if (currentPage > 1) { currentPage--; loadStudents(); }
    });
    nextButton.addEventListener('click', () => {
        currentPage++;
        loadStudents();
    });

    async function loadStudents() {
        if (requestController) requestController.abort();
        requestController = new AbortController();
        studentResults.innerHTML = '<tr><td colspan="5">Loading...</td></tr>';

        try {
            const url = @json(route('students.data')) + '?q=' + encodeURIComponent(studentSearch.value) + '&page=' + currentPage;
            const response = await fetch(url, { headers: { 'Accept': 'application/json' }, signal: requestController.signal });
            if (!response.ok) throw new Error('Request failed');
            const result = await response.json();
            studentResults.innerHTML = '';

            if (result.data.length === 0) {
                studentResults.innerHTML = '<tr><td colspan="5">No students found.</td></tr>';
            }

            result.data.forEach(student => {
                const row = document.createElement('tr');
                row.innerHTML = `<td>${student.id}</td><td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td><td>${escapeHtml(student.phone)}</td>
                    <td><a href="${student.show_url}">View</a> <a href="${student.edit_url}">Edit</a>
                    <form method="POST" action="${student.delete_url}" style="display:inline">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="_method" value="DELETE"><button type="submit">Delete</button>
                    </form></td>`;
                studentResults.appendChild(row);
            });

            currentPage = result.current_page;
            pageInfo.textContent = `Page ${result.current_page} of ${result.last_page} — ${result.total} students`;
            previousButton.disabled = result.current_page <= 1;
            nextButton.disabled = result.current_page >= result.last_page;
        } catch (error) {
            if (error.name !== 'AbortError') pageInfo.textContent = 'Unable to load students. Please try again.';
        }
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
    }

    loadStudents();
    </script>
</x-layouts.app>