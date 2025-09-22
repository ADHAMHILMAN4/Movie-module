@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Add Movie</h2>
    @include('movie._form', [
        'action' => route('movies.store'),
        'isEdit' => false,
        'isView' => false,
        'movie' => null
    ])
</div>
@endsection
