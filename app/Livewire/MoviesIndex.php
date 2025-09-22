<?php

namespace App\Livewire;

use App\Models\movieModel;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\MovieTicket; // make sure your model name matches

class MoviesIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap'; // for Bootstrap pagination UI

    public function render()
    {
        $movies = movieModel::orderBy('created_at', 'desc')->paginate(10);
        $this->dispatch('swal', [
            'title' => 'Success',
            'text' => 'Movie ticket created!',
            'icon' => 'success',
        ]);


        return view('livewire.movies-index', [
            'movies' => $movies
        ]);
    }

    
}
