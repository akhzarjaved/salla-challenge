<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketCreationRequest;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{

    /**
     * NOTE: Created a new request class TicketCreationRequest to validate the incoming request data.
     *
     */
    public function store(TicketCreationRequest $request)
    {

        /**
         * NOTE: Passing only Validated data to the Ticket model
         */
        $ticket = Ticket::create($request->validated());

        return response()->json([
            'ok' => true,
            'ticket_id' => $ticket->id,
        ]);
    }
}
