urces/views/index.blade.php:
<table border="1">
<tr>
 <th>Name</th>
 <th>Course</th>
 <th>Marks</th>
 <th>Actions</th>
</tr>
@foreach($students as $student)
<tr>
 <td>{{ $student->name }}</td>
 <td>{{ $student->course }}</td>
 <td>{{ $student->marks }}</td>
 <td>
 <a href="/edit/{{ $student->id }}">Edit</a>
 <form action="/delete/{{ $student->id }}" method="POST" style="display:inline;">
 @csrf
 @method('DELETE')
  <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
 </form>
 </td>
</tr>
@endforeach
</table>
