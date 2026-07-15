<div>
    <a href="{{ route('dashboard') }}">dashboard</a>
@if(session('success'))
<p>{{ session('success') }}</p>
@endif
<form action="{{ route('post_profile')}}" method="post" enctype="multipart/form-data">
    @csrf
<input type="text" name="course" placeholder="course e.g LCS"> <br> <br>
<input type="file" name="image"> <br> <br>

<select name="year_of_study" id="">
    <option value="1">Year 1</option>
    <option value="2">Year 2</option>
    <option value="3">Year 3</option>
</select>

<button type="submit">
    submit
</button>
</form>

</div>
