@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Edit Movie</h2>
    @include('movie._form', [
        'movie' => $movie,
        'action' => '#', // no action since it’s view only
        'isEdit' => false,
        'isView' => true
    ])
</div>
@endsection
