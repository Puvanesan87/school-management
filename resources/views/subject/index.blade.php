
<h2>Subjects</h2>
<a href="{{ route('subjects.create') }}">➕ Add New Subject</a>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Subject Name</th>
            <th>Lecturer (One-to-One)</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($subjects as $subject)
        <tr>
            <td>{{ $subject->subject_id }}</td>
            <td>{{ $subject->subject_name }}</td>
            <td>{{ $subject->lecturer->lecturer_name ?? 'N/A' }}</td>
            <td>
                <a href="{{ route('subjects.show', $subject->subject_id) }}">👁 View</a> |
                <a href="{{ route('subjects.edit', $subject->subject_id) }}">✏️ Edit</a> |
                <form action="{{ route('subjects.destroy', $subject->subject_id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')">🗑 Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<br><br>
<button><a href="/students">STUDENT</a></button>
<button><a href="/lecturers">LECTURER</a></button>
