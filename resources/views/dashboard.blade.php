<x-app-layout>
    <!-- Bootstrap CDN (added here for table styling) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Tickets</h1>
            <a href="{{ route('tickets.create') }}" class="btn btn-primary">Create Ticket</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Ticket ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Title</th>
                                <th scope="col">Status</th>
                                <th scope="col">Created</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tickets ?? [] as $ticket)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $ticket->ticket_id }}</td>
                                    <td>{{ $ticket->name }}</td>
                                    <td>{{ $ticket->email }}</td>
                                    <td>{{ $ticket->title }}</td>
                                    <td>
                                        <span
                                            class="badge
											@if (strtolower($ticket->status) === strtolower(\App\TicketStatusEnum::CLOSED->value ?? 'closed')) badge-bg-secondary bg-secondary
											@elseif(strtolower($ticket->status) === strtolower(\App\TicketStatusEnum::OPEN->value ?? 'open')) bg-success
											@elseif(strtolower($ticket->status) === strtolower(\App\TicketStatusEnum::PENDING->value ?? 'pending')) bg-warning text-dark
											@else bg-info text-dark @endif
										">{{ $ticket->status }}</span>
                                    </td>
                                    <td>{{ $ticket->created_at ? $ticket->created_at->format('Y-m-d H:i') : '-' }}</td>
                                    <td>
                                        <a href="{{ route('tickets.show', $ticket) }}"
                                            class="btn btn-sm btn-outline-primary">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">No tickets found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        {{-- 
		<div class="d-flex justify-content-center mt-3">
			@if (method_exists($tickets ?? null, 'links'))
				{{ $tickets->links() }}
			@endif
		</div> --}}
    </div>

</x-app-layout>
