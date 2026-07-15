<div>
    <a href="{{ route('dashboard') }}">
        dashboard
    </a>
@if(session('success'))
<p>{{ session('success') }}</p>
@endif

    @foreach($users as $user)




@forelse($messages as $message)
    @if(auth()->user()->id==$message->sender_id)
    
        <h4>{{ $message->message }}</h4>
     @else
        <p>{{ $message->message }}</p>
    @endif

{{ $message->created_at->format('g:i A') }}
@empty

    <p>No messages yet.</p>

@endforelse





<p>#{{ $user->id }}</p>
<p>{{ $user->name }}</p>
<div>
   <form action="{{ route('messages.store',$user->id) }}" method="post">
    @csrf
    <input type="text" value="{{ $user->id }}" name="receiver_id" hidden>
    <input type="text" name="message"> 
    <button type="submit">
        send
    </button>
   </form> 
</div>

    @endforeach
</div>
