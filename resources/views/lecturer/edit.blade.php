
<h2>Edit Lecturer</h2>

<form action="{{ route('lecturers.update', $lecturer->lecturer_id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Lecturer Name:</label><br>
    <input type="text" name="lecturer_name" value="{{ old('lecturer_name', $lecturer->lecturer_name) }}"><br><br>

    @if($errors->any())
        <div style="color:red;">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <button type="submit">Update</button>
</form>
<a href="{{ route('lecturers.index') }}">⬅ Back to List</a>

