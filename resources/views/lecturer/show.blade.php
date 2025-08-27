
<h2>Lecturer Details</h2>

<p><strong>ID:</strong> {{ $lecturer->id }}</p>
<p><strong>Name:</strong> {{ $lecturer->lecturer_name }}</p>
<p><strong>Subject:</strong> {{ $lecturer->subject->subject_name ?? 'N/A' }}</p>

<a href="{{ route('lecturers.index') }}">⬅ Back to List</a>

