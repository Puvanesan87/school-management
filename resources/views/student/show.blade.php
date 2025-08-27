
<h2>Student Details</h2>

<p><strong>Name:</strong> {{ $student->student_name }}</p>

<p><strong>Lecturers:</strong><br>
@foreach($student->lecturers as $lecturer)
    {{ $lecturer->lecturer_name }}<br>
@endforeach
</p>

<p><strong>Subjects:</strong><br>
@foreach($student->subjects as $subject)
    {{ $subject->subject_name }}<br>
@endforeach
</p>

<a href="{{ route('students.index') }}">Back</a>

