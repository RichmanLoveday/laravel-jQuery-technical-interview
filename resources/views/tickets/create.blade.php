<x-app-layout>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container my-4">

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('tickets.store') }}" id="ticketForm" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            class="form-control @error('title') is-invalid @enderror">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" rows="5"
                            class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        {{-- <div class="col-md-4">
                            <label for="ticket_id" class="form-label">Ticket ID (optional)</label>
                            <input type="text" name="ticket_id" id="ticket_id" value="{{ old('ticket_id') }}"
                                class="form-control @error('ticket_id') is-invalid @enderror">
                            @error('ticket_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> --}}

                        {{-- <div class="col-md-4">
							<label for="status" class="form-label">Status</label>
							<select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
								@foreach (\App\TicketStatusEnum::cases() as $case)
									<option value="{{ $case->value }}" {{ old('status') == $case->value ? 'selected' : '' }}>{{ $case->value }}</option>
								@endforeach
							</select>
							@error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
						</div> --}}

                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" id="btn-submit" class="btn btn-primary w-100">Create Ticket</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {

                $('#ticketForm').on('submit', function(e) {
                    e.preventDefault();
                    $btn = $(this).find('#btn-submit');

                    $.ajax({
                        url: $(this).attr('action'),
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            name: $('#name').val(),
                            email: $('#email').val(),
                            title: $('#title').val(),
                            description: $('#description').val()
                        },
                        beforeSend: function() {
                            $btn.prop('disabled', true).text("Creating...");
                        },
                        success: function(response) {
                            if (response.status) {
                                $("#ticketForm")[0].reset();
                                alert(response.message);
                                $btn.prop('disabled', false).text("Create Ticket");
                            }
                        },
                        error: function(xhr) {
                            // console.log(xhr);
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                let messages = [];

                                $.each(errors, function(key, value) {
                                    messages.push(value[0]);
                                });

                                alert(messages.join('\n'));
                            } else {
                                alert('Something went wrong. Please try again.');
                            }


                            $btn.prop('disabled', false).text("Create Ticket");
                        },
                    })
                });
            });
        </script>
    @endpush

</x-app-layout>
