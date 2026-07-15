<div>

<a href="{{ route('dashboard') }}">
    dashboard
</a>
@foreach(auth()->user()->cart_items as $item)
<p>{{ $item->product->name }}</p>
<p>total_price: {{ $item->quantity*$item->product->current_price }}</p>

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

<button>
    <a href="/checkout">
        check out
    </a>
</button>
</div>
