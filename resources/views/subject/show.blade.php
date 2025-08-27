
<h2>Subject Details</h2>

<p><strong>ID:</strong> {{ $subject->subject_id }}</p>
<p><strong>Name:</strong> {{ $subject->subject_name }}</p>
<p><strong>Lecturer:</strong> {{ $subject->lecturer->lecturer_name ?? 'N/A' }}</p>

<a href="{{ route('subjects.index') }}">⬅ Back to List</a>

