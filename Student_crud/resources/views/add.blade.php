<form method="POST" action="/store">
 @csrf
 Name: <input type="text" name="student_name"><br>
 Course: <input type="text" name="student_course"><br>
 Marks: <input type="number" name="student_marks"><br>
 <button type="submit">Save</button>
</form>

@if(session('success'))
 <div style="color: green; font-weight: bold;">
 {{ session('success') }}
 </div>
@endif

@if($errors->any())
 <div style="color: red;">
 <ul>
 @foreach($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
@endif

@if(session('success'))
 <div style="color: green; font-weight: bold;">
 {{ session('success') }}
 </div>
@endif

@if($errors->any())
 <div style="color: red;">
 <ul>
 @foreach($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
@endif