<div>
<a href="{{ route('dashboard') }}">dashboard</a>
<p> #{{ auth()->user()->profile->id }}</p>
<p>{{ auth()->user()->name }}</p>
<p>{{ auth()->user()->profile->course }}</p>
<p>year {{ auth()->user()->profile->year_of_study }}</p>

<img src="{{ asset('storage/'.auth()->user()->profile->image) }}" 
alt="" width="200" height="200"> <br> <br>
{{-- update profile--}}

<button>
    <a href="{{ route('update_profile') }}">
        update profile
    </a>
</button>

</div>
