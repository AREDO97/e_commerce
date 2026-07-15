<div>
    @if(session('success'))
    <p>{{ session('success') }}</p>
    @endif
    <p>upload video</p>
<form action="{{ route('videos.store') }}" method="post" enctype="multipart/form-data">
    @csrf
<input type="text" name="caption" placeholder="caption"><br> <br>
<p>choose video to upload</p>
<input type="file" name="video"> <br> <br>
<button type="submit">
    upload
</button>
</form>

</div>
