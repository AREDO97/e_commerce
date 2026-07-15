@foreach ($students as $student)

    <p>Name: {{ $student->name }}</p>

    <p>Hobbies:</p>

    <ul>
        @foreach ($student->hobbies as $hobby)
            <li>{{ $hobby }}</li>
        @endforeach
    </ul>

@endforeach