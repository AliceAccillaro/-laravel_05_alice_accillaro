<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MovieController extends Controller
{
    public $movies = [
        ['id' => 1, 'title' => 'Psycho', 'director' => 'Alfred Hitchcock', 'img' => '/media/poster/psycho.jpg', 'genres' => 'Horror'],
        ['id' => 2, 'title' => 'American Graffiti', 'director' => 'George Lucas', 'img' => '/media/poster/americangraffiti.jpg', 'genres' => 'Drama'],
        ['id' => 3, 'title' => 'Grease', 'director' => 'Nancy Meyers', 'img' => '/media/poster/grease.jpg', 'genres' => 'Musical'],
        ['id' => 4, 'title' => 'Titanic', 'director' => 'James Cameron', 'img' => '/media/poster/titanic.jpg', 'genres' => 'Romance'],
        ['id' => 5, 'title' => 'Minions', 'director' => 'Pierre Coffin', 'img' => '/media/poster/minion.jpg', 'genres' => 'Comedy'],
    ];

    public function MovieList(){
    return view('movie.movies', ['movies' => $this->movies]);
    }

    public function MovieDetail($id){
        foreach ($this->movies as $movie) {
            if ($id == $movie['id']) {
                return view('movie.movie-detail', ['movie' => $movie]);
            }
        }
    }
}
