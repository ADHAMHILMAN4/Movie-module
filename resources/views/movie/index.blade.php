@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Movie Tickets</h2>
    <a href="{{ route('movies.store') }}" class="btn btn-primary btn-sm" >Add</a>
<br></br>
    @livewire('movies-index')
    {{-- @livewire('hello-world') --}}



</div>
@endsection
