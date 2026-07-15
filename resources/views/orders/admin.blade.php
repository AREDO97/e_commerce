<div>
<button>
    <a href="{{ route('dashboard') }}">dashboard</a>
</button>

@if(session('success'))
<p>{{ session('success') }}</p>
@endif

<p>view all customer orders</p>
@foreach($orders as $order)
<p>#{{ $order->id }}</p>
<p>{{ $order->user->name }}</p>
<p>{{ $order->total_price }}</p>

<p>{{ $order->status }}</p>


<!--  fixing pick up location  -->

@if($order->pick_up_location==1)
<p>Kampala</p>
@endif
@if($order->pick_up_location==2)
<p>lira</p>
@endif
@if($order->pick_up_location==3)
<p>Jinja</p>
@endif

<!-- mark as ready for pick up -->
@if($order->status=='pending')
<form action="{{ route('orders.update',$order->id) }}" method="post">
@csrf
@method('PATCH')
<button type="submit">
    mark as shipped
</button>

</form>
@endif


<!-- mark as completed -->
@if($order->status=='Ready for pick up')
<form action="{{ route('orders.update',$order->id) }}" method="post">
@csrf
@method('PATCH')
<button type="submit">
    mark as completed
</button>

</form>
@endif



@endforeach
</div>
