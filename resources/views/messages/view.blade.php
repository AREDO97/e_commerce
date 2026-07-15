<a href="{{route('dashboard')}}">
    dashboard
</a>

@forelse($messages as $message)

    <div>
        <p>{{ $message->message }}</p>
        <p>{{ $message->created_at->diffForHumans() }}</p>
    </div>

@empty

    <p>No messages yet.</p>

@endforelse