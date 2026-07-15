<div>
@if(session('success'))
<p>{{ session('success') }}</p>
@endif

    <button>
        <a href="{{ route('dashboard') }}">dashboard</a>
    </button>
@foreach(auth()->user()->orders as $order)
<p>#{{ $order->id }}</p>

<!--pending status-->
@if($order->status =='pending')
<p>Your order has been received</p>
<p>status: {{ $order->status }}</p>
<p>{{ $order->created_at }}</p>
<form action="{{ route('orders.destroy',$order->id) }}" method="post">
    @csrf
    @method('DELETE')
    <button type="submit">
        cancel
    </button>
</form>

@endif

<!-- ready for pick up status -->

@if($order->status =='Ready for pick up')
<p>Your order is ready to be picked up</p>
<p> status: {{ $order->status }}</p>
@endif



<!-- completed order -->

@if($order->status =='completed')
<p>Thank you for choosing Roefixug</p>
<p>status :{{ $order->status }}</p>
@endif


@endforeach
</div>
