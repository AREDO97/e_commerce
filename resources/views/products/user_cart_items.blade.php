<div>

<a href="{{ route('dashboard') }}">
    dashboard
</a>
@foreach(auth()->user()->cart_items as $item)
<p>{{ $item->product->name }}</p>


<form action="/removeItem/{{ $item->id }}" method="post">
    @csrf
    <button type="submit">
        remove
    </button>
</form>


<form action="/increaseQuantity/{{ $item->id }}" method="post">
    @csrf
    <button type="submit">
        +
    </button>
</form>



<span> {{ $item->quantity }}</span>
<form action="/reduceQuantity/{{ $item->id }}" method="post">
       @csrf
    <button type="submit">
        -
    </button>
</form>
@endforeach
</div>
