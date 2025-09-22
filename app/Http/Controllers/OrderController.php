<?php

namespace App\Http\Controllers;

use App\Models\movieModel;
use App\Models\orderModel;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $orders = OrderModel::with('movieTicket')
            ->orderBy('created_at', 'asc') // newest first
            ->paginate(10);

            return view('order.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
 $movies = movieModel::orderBy('screen_start', 'asc')->get();        return view('order.view', compact('movies'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'movie_ticket_id' => 'required|exists:movie_tickets,id',
        'no_of_ticket' => 'required|integer|min:1',
    ]);

    // Find the movie ticket
    $movieTicket = \App\Models\movieModel::findOrFail($validated['movie_ticket_id']);

    // Check if enough tickets are available
    if ($movieTicket->units < $validated['no_of_ticket']) {
        return redirect()->back()->with('error', 'Not enough tickets available!');
    }

    // Add hardcoded customer name
    $validated['customer_name'] = 'John Doe';

    // Create the order
    orderModel::create($validated);

    // Subtract tickets
    $movieTicket->decrement('units', $validated['no_of_ticket']);

    return redirect()->route('orders.index')->with('success', 'Order created successfully!');
}



    /**
     * Display the specified resource.
     */
    public function show($id)
    {
            $movie = movieModel::findOrFail($id);
    return view('movies._form', [
        'movie' => $movie,
        'action' => '#', // no action since it’s view only
        'isEdit' => false,
        'isView' => true
    ]);
    }

        public function view($id)
        {
            $movie = movieModel::findOrFail($id);

            return view('order.edit', compact('movie'));
        }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(orderModel $orderModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, orderModel $orderModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(orderModel $orderModel)
    {
        //
    }
}
