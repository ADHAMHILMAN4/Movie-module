<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\OrderModel;

class OrdersIndex extends Component
{
    use WithPagination;

    // 👇 Add this line
    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $orders = OrderModel::with('movieTicket')
        ->orderBy('created_at', 'desc') // newest first
        ->paginate(10);

        return view('livewire.orders-index', [
            'orders' => $orders,
        ]);
    }
}
