<div>
<button>
    <a href="{{ route('dashboard') }}">
        dashboard
    </a>
</button>
<button>
    <a href="{{ route('cartItems') }}">
        back to cart
    </a>
</button>
@if(session('success'))
<p>{{ session('success') }}</p>
@endif
<form action="{{ route('orders.store') }}" method="post">
    <input type="text" name="contact" placeholder="phone"> <br> <br>
    <label for="pick up location">pick up location</label> <br> <br>
    <select name="pick_up_location" id="">
<option value="1">kampala</option>
<option value="2">lira</option>
<option value="3">jinja</option>
    </select> <br> <br>
    <textarea name="oder_notes" id="">

    </textarea> <br> <br>
 <button type="submit">
    confirm order
 </button>   
</form>

</div>
