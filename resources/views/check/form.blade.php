@if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
    <div>
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('students.store') }}" method="POST">
    @csrf

    <div>
        <label>Name</label> <br>

        <input
            type="text"
            name="name"
        >
    </div>

    <br>

    <div>

        <p>Select your hobbies</p>

        <label>
            <input type="checkbox"
                   name="hobbies[]"
                   value="Football">

            Football
        </label>

        <br>

        <label>
            <input type="checkbox"
                   name="hobbies[]"
                   value="Music">

            Music
        </label>

        <br>

        <label>
            <input type="checkbox"
                   name="hobbies[]"
                   value="Reading">

            Reading
        </label>

        <br>

        <label>
            <input type="checkbox"
                   name="hobbies[]"
                   value="Coding">

            Coding
        </label>

    </div>

    <br>

    <button type="submit">
        Save
    </button>

</form>