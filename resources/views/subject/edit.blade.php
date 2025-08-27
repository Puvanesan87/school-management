
<h2>Edit Subject</h2>

<form action="{{ route('subjects.update', $subject->subject_id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Subject Name:</label><br>
    <input type="text" name="subject_name" value="{{ old('subject_name', $subject->subject_name) }}"><br><br>

    <label>Assign Lecturer:</label><br>
    <select name="lecturer_id">
        <option value="">-- Select Lecturer --</option>
        @foreach($lecturers as $lecturer)
            <option value="{{ $lecturer->lecturer_id }}"
                {{ old('lecturer_id', $subject->lecturer_id) == $lecturer->lecturer_id ? 'selected' : '' }}>
                {{ $lecturer->lecturer_name }}
            </option>
        @endforeach
    </select><br><br>

    @if($errors->any())
        <div style="color:red;">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <button type="submit">Update</button>
</form>
<a href="{{ route('subjects.index') }}">⬅ Back to List</a>

