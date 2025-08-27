
<h2>Students</h2>
<a href="{{ route('students.create') }}">Add Student</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Lecturers</th>
        <th>Subjects</th>
        <th>Actions</th>
    </tr>
    @foreach($students as $student)
    <tr>
        <td>{{ $student->student_id }}</td>
        <td>{{ $student->student_name }}</td>
        <td>
            @foreach($student->lecturers as $lecturer)
                {{ $lecturer->lecturer_name }}<br>
            @endforeach
        </td>
        <td>
            @foreach($student->subjects as $subject)
                {{ $subject->subject_name }}<br>
            @endforeach
        </td>
        <td>
            <a href="{{ route('students.show', $student->student_id) }}">View</a> |
            <a href="{{ route('students.edit', $student->student_id) }}">Edit</a> |
            <form action="{{ route('students.destroy', $student->student_id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
<br><br>
<button><a href="/lecturers">LECTURER</a></button>
<button><a href="/subjects">SUBJECT</a></button>
