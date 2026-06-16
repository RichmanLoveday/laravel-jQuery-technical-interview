<?php

namespace App\services\interfaces;

use App\Models\Ticket;
use Illuminate\Pagination\LengthAwarePaginator;

interface TicktetServiceInterface {
    public function store(array $data): Ticket;

    public function update(array $data, int $id): Ticket;

     public function fetchTickets(): LengthAwarePaginator;
}
