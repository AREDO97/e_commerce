<div>
<a href="{{ route('dashboard') }}">dashboard</a>

@if(session('success'))
<p>{{ session('success') }}</p>
@endif
<form action="{{ route('updated_profile',auth()->user()->profile->id)}}" 
method="post" enctype="multipart/form-data">
@csrf
<input type="text" name="course" placeholder="course e.g LCS" 
value="{{ auth()->user()->profile->course }}"> <br> <br>
<input type="file" name="image"> <br> <br>

<select name="year_of_study" id="">
    <option value="1">Year 1</option>
    <option value="2">Year 2</option>
    <option value="3">Year 3</option>
</select> <br> <br>

<button type="submit">
    update profile
</button>
</form>


</div>
