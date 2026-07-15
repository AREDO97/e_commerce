<div>
@foreach($videos as $video)
<p>{{ $video->caption }}</p>
<p>{{ $video->user->name }}</p>
<video src="{{ asset('storage/'.$video->video_path) }}" controls width="200" height="200">
</video>
    @endforeach

</div>
