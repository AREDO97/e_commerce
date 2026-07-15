<div>

<form action="/payment" method="POST">
    @csrf

    <input
        type="text"
        name="phone"
        placeholder="Phone Number">

    <input
        type="number"
        name="amount"
        placeholder="Amount">

    <button>
        Pay
    </button>
</form>
</div>
