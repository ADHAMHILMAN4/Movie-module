<div>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Showtime</th>
                <th>Status</th>
                <th>Action</th> {{-- New Column --}}
            </tr>
        </thead>
        <tbody>
            @forelse ($movies as $movie)
                <tr>
                    <td>{{ $movie->title }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($movie->screen_start)->format('H:i A') }}
                        -
                        {{ \Carbon\Carbon::parse($movie->screen_end)->format('H:i A') }}
                    </td>
                    <td>
                        @if ($movie->units == 0)
                            <span class="badge bg-danger">Sold</span>
                        @elseif ($movie->units <= 10)
                            <span class="badge bg-warning text-dark">Selling Fast</span>
                        @else
                            <span class="badge bg-success">Available</span>
                        @endif
                    </td>
                        <td>
                            <a href="{{ route('movies.view', $movie->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No movies found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    

    <div class="mt-3">
        {{ $movies->links() }}
    </div>
</div>
