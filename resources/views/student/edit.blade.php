
<h2>Edit Student</h2>

<form action="{{ route('students.update', $student->student_id) }}" method="POST">
    @csrf @method('PUT')

    <label>Student Name:</label>
    <input type="text" name="student_name" value="{{ $student->student_name }}"><br><br>

    <label>Lecturers:</label><br>
    @foreach($lecturers as $lecturer)
        <input type="checkbox" name="lecturer_ids[]" value="{{ $lecturer->lecturer_id }}"
            {{ in_array($lecturer->lecturer_id, $student->lecturers->pluck('lecturer_id')->toArray()) ? 'checked' : '' }}>
        {{ $lecturer->lecturer_name }}<br>
    @endforeach

    <label>Subjects:</label><br>
    @foreach($subjects as $subject)
        <input type="checkbox" name="subject_ids[]" value="{{ $subject->subject_id }}"
            {{ in_array($subject->subject_id, $student->subjects->pluck('subject_id')->toArray()) ? 'checked' : '' }}>
        {{ $subject->subject_name }}<br>
    @endforeach

    <button type="submit">Update</button>
</form>

 <br><br>
    <a href="/students">BACK</a>