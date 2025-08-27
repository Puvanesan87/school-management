
    <div class="container">
        <h2>Create Student</h2>

        {{-- Error Messages --}}
        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Success Message --}}
        @if(session('success'))
            <div style="color: green;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            {{-- Student Name --}}
            <div>
                <label for="student_name">Student Name:</label>
                <input type="text" name="student_name" id="student_name" value="{{ old('student_name') }}" required>
            </div><br>

            {{-- Lecturers --}}
            <div>
                <label>Lecturers:</label><br>
                @foreach($lecturers as $lecturer)
                    <input type="checkbox" name="lecturer_ids[]" value="{{ $lecturer->lecturer_id }}"
                        {{ (is_array(old('lecturer_ids')) && in_array($lecturer->lecturer_id, old('lecturer_ids'))) ? 'checked' : '' }}>
                    {{ $lecturer->lecturer_name }}<br>
                @endforeach
            </div><br>

            {{-- Subjects --}}
            <div>
                <label>Subjects:</label><br>
                @foreach($subjects as $subject)
                    <input type="checkbox" name="subject_ids[]" value="{{ $subject->subject_id }}"
                        {{ (is_array(old('subject_ids')) && in_array($subject->subject_id, old('subject_ids'))) ? 'checked' : '' }}>
                    {{ $subject->subject_name }}<br>
                @endforeach
            </div><br>

            <button type="submit">Save Student</button>
        </form>
    </div>
    
    <br><br>
    <a href="/students">BACK</a>

