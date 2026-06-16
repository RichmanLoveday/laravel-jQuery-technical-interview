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
                                    <td class="status">
                                        <span
                                            class="badge
											@if (strtolower($ticket->status) === strtolower(\App\TicketStatusEnum::OPEN->value ?? 'open')) bg-success
											@else badge-bg-secondary bg-secondary @endif
										">{{ $ticket->status }}
                                        </span>
                                    </td>
                                    <td>{{ $ticket->created_at ? $ticket->created_at->format('Y-m-d H:i') : '-' }}</td>
                                    <td>


                                        <button class="btn btn-sm btn-primary updateStatus"
                                            data-status="{{ $ticket->status }}"
                                            data-url="{{ route('tickets.update', $ticket->id) }}">
                                            {{ $ticket->status === 'open' ? 'Resolve' : 'Open' }}
                                        </button>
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

        <div class="d-flex justify-content-center mt-3">
            {{ $tickets->links() }}
        </div>
    </div>


    @push('scripts')
        <script>
            $(document).ready(function() {
                console.log("Tes");

                $('.updateStatus').on('click', function() {
                    const btn = $(this);
                    const status = btn.data('status');
                    const statusVar = status == 'open' ? 'resolved' : 'open';
                    console.log(statusVar)

                    const url = btn.data('url');

                    $.ajax({
                        url: url,
                        method: "PUT",
                        data: {
                            'xsrf-token': $('meta[name="csrf-token"]').attr('content'),
                            'status': statusVar,
                        },
                        beforeSend: function() {
                            btn.prop('disabled', true);
                        },
                        success: function(res) {
                            if (res.status) {
                                const statusField = btn.closest('tr').find('.status');
                                let text = res.ticket.status == 'open' ? 'Resolve' : 'Open';
                                let statusFieldHtml = `<span
                                            class="badge ${res.ticket.status == 'open' ? 'bg-success' : 'badge-bg-secondary bg-secondary'}">${res.ticket.status}
                                        </span>`;

                                statusField.html(statusFieldHtml);
                                btn.prop('disabled', false).text(text).data('status', res.ticket
                                    .status);

                                alert(res.message);
                            }
                        },
                        error: function(xhr) {
                            console.log(xhr)
                            btn.prop('disabled', false);
                            alert(xhr);
                        },
                    })
                })


            });
        </script>
    @endpush

</x-app-layout>
