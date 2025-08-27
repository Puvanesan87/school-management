
<h2>Lecturers</h2>
<a href="{{ route('lecturers.create') }}">➕ Add New Lecturer</a>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Subject (One-to-One)</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($lecturers as $lecturer)
        <tr>
            <td>{{ $lecturer->id }}</td>
            <td>{{ $lecturer->lecturer_name }}</td>
            <td>{{ $lecturer->subject->subject_name ?? 'N/A' }}</td>
            <td>
                |
                <a href="{{ route('lecturers.show', $lecturer->id) }}">👁 View</a>

                <a href="{{ route('lecturers.edit', $lecturer->id) }}">✏️ Edit</a> |
                <form action="{{ route('lecturers.destroy', $lecturer->id) }}" method="POST" style="display:inline;">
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
<button><a href="/subjects">SUBJECT</a></button>

