@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Create Order</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

<form action="{{ route('orders.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="movie_ticket_id" class="form-label">Movie</label>
        <select name="movie_ticket_id" id="movie_ticket_id" class="form-control" required>
            @foreach($movies as $movie)
                <option value="{{ $movie->id }}">
                    {{ $movie->title }} ({{ \Carbon\Carbon::parse($movie->screen_start)->format('H:i A') }}
                    - {{ \Carbon\Carbon::parse($movie->screen_end)->format('H:i A') }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="no_of_ticket" class="form-label">Number of Tickets</label>
        <input type="number" name="no_of_ticket" id="no_of_ticket" class="form-control" min="1" required>
    </div>

    <button type="submit" class="btn btn-primary">Create Order</button>
</form>

</div>
@endsection
