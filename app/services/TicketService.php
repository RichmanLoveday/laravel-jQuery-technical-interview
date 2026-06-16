<?php

namespace App\services;

use App\Models\Ticket;
use App\services\interfaces\TicktetServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Override;

class TicketService implements TicktetServiceInterface {

    public function store(array $data): Ticket
    {
        $ticketId = bcrypt(Str::random(16));
        $data['ticket_id'] = $ticketId;

        // save new ticket
        $ticket = Ticket::create($data);
        return $ticket;
    }


    public function fetchTickets(): LengthAwarePaginator {
        return Ticket::orderBy('id', 'desc')
                ->paginate(2);
    }

    public function update(array $data, int $id): Ticket
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update($data);
        return $ticket->fresh();
    }
}
