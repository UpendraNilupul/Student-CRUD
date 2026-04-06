<form method="POST" action="/update/{{ $student->id }}">
 @csrf
 @method('PUT')
 Name: <input type="text" name="student_name" value="{{ $student->name }}"><br>
 Course: <input type="text" name="student_course" value="{{ $student->course }}"><br>
 Marks: <input type="number" name="student_marks" value="{{ $student->marks }}"><br>
 <button type="submit">Update</button>
</form>