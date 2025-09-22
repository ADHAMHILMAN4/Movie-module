@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Edit Movie</h2>
    @include('movie._form', [
        'action' => route('movies.update', $movie->id),
        'isEdit' => true,
        'isView' => false,
        'movie' => $movie
    ])
</div>
@endsection
