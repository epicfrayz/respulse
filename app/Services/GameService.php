<?php
namespace App\Services;

use App\Models\Game;

class GameService {

    public function getAll() {
        return Game::all();
    }

    public function getById($gameId) {
        return Game::findOrFail($gameId);
    }

}