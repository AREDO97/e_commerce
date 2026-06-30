<div>

    <p>
        <a href="{{ route('dashboard') }}">
        dashboard
    </a>
    </p>
    <p>
        <a href="{{ route('products.create') }}">
        create product
    </a>
    </p>
     @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
     @endif

@if(auth()->user()->cart_items->count()>0)
<a href="{{ route('cartItems') }}">
<p>{{ auth()->user()->cart_items->count() }}</p>
</a>

@endif


@foreach($products as $product)
<img src="{{ asset('storage/' .$product->image) }}" alt="" width="150" height="200">
<p>{{ $product->name}}</p>
<p>{{ $product->original_price}}</p>

<form action="/cart/{{ $product->id }}" method="post">
    @csrf
    <button type="submit">
        Add to cart
    </button>
</form>
@endforeach

</div>
