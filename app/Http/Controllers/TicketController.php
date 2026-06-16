<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketRequestCreate;
use App\services\interfaces\TicktetServiceInterface;
use App\TicketStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Enum;

class TicketController extends Controller
{
    public function __construct(
        protected TicktetServiceInterface $ticketService,
    ){}


    public function index(){
        $tickets = $this->ticketService->fetchTickets();
        return view('tickets.index', compact('tickets'));
    }

    public function create() {

        return view('tickets.create');
    }

    public function store(Request $request) {
         $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        ], [
            'name.required' => 'Please enter name',
            'email.required' => 'Please enter email',
            'title.required' => 'Please enter title',
            'description.required' => 'Please enter description',
        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $ticket = $this->ticketService->store($validator->validated());
            return response()->json([
                "status" => true,
                "message" => "Ticked added successfully",
                "ticket" => $ticket,
            ]);

        } catch(\Exception $e) {
            logger()->error("An error occurred while creating ticket: " . $e->getMessage());
            return response()->json(["message" => "An error occurred"]);
        }
    }

    public function show() {}

    public function update(Request $request, int $id) {
        $validated = $request->validate(
            [ 'status' => ['required', new Enum(TicketStatusEnum::class)]]
        );


         try {
            $ticket = $this->ticketService->update($validated, $id);
            return response()->json([
                "status" => true,
                "message" => "Ticked updated successfully",
                "ticket" => $ticket,
            ]);

        }catch(\Exception $e) {
            logger()->error("An error occurred while updating ticket: " . $e->getMessage());
            return response()->json(["message" => "An error occurred"]);
        }
    }
}
