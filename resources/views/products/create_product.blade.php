<div>

  <p>
        <a href="{{ route('products.index') }}">
        view products
    </a>
    </p>

     <p>create product</p>
     @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
     @endif
     <form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="text" name="name" placeholder="product name"> <br> <br>
    <input type="text" name="description" placeholder="description"> <br> <br>
    <input type="text" name="original_price" placeholder="price"> <br> <br>
    <input type="text" name="current_price" placeholder="price"> <br> <br>
    <input type="file" name="image"> <br> <br>
    <select name="category" id="">
        <option value="1">shoes</option>
        <option value="2">clothes</option>
        <option value="3">bags</option>
    </select> <br> <br>
    <input type="text" name="stock" placeholder="available stock"> <br> <br>
<button type="submit">
    create product
</button>

     </form>
</div>
