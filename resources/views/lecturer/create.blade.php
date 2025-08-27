
<h2>Create Lecturer</h2>

<form action="{{ route('lecturers.store') }}" method="POST">
    @csrf

    <label>Lecturer Name:</label><br>
    <input type="text" name="lecturer_name" value="{{ old('lecturer_name') }}"><br><br>

   

     {{-- பாடம் தேர்வு (ஐச்சிகை) --}}
    @if(isset($subjects))
        <label>பாடம்:</label><br>
        <select name="subject_id">
            <option value="">பாடத்தைத் தேர்வு செய்க</option>
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                    {{ $subject->subject_name }}
                </option>
            @endforeach
        </select><br><br>
    @endif

    <button type="submit">Save</button>
</form>
<a href="{{ route('lecturers.index') }}">⬅ Back to List</a>

