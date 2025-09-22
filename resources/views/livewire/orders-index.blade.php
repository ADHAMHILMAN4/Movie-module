<div>
    <h2 class="mb-4">Order List</h2>
    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">Add</a>
    <br><br>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Movie Title</th>
                <th>Screen Time</th>
                <th>Number of Tickets</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $index => $order)
                <tr>
                    <td>{{ $orders->firstItem() + $index }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->movieTicket->title ?? 'N/A' }}</td>
                    <td>
                        @if($order->movieTicket)
                            {{ \Carbon\Carbon::parse($order->movieTicket->screen_start)->format('h:i A') }}
                            -
                            {{ \Carbon\Carbon::parse($order->movieTicket->screen_end)->format('h:i A') }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $order->no_of_ticket }}</td>
                    <td>
                       @if($order->movieTicket)
                            <a href="{{ route('orders.view', $order->movieTicket->id) }}" class="btn btn-primary btn-sm">View</a>
                        @endif

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No orders found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
</div>
