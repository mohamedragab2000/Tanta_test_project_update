<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRelies;
use App\Http\Requests\StoreTicket;
use App\Models\Replay;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReplayController extends Controller
{
    /**
     * Display a listing of the resource.
     */


public function index($projectId, $ticketId)
{
    // Verify the ticket belongs to the project
    $ticket = Ticket::where('id', $ticketId)
                ->where('project_id', $projectId)
                ->firstOrFail();

    $replies = Replay::where('ticket_id', $ticketId)
                ->where('project_id', $projectId) // Add project_id filter
                ->with('user')
                ->orderBy('created_at', 'asc')
                ->get();

    return response()->json([
        'success' => true,
        'data' => $replies,
        'message' => 'Replies retrieved successfully'
    ]);
}

public function store(StoreRelies $request, $projectId, $ticketId)
{
    // Verify the ticket belongs to the project
    $ticket = Ticket::where('id', $ticketId)
                ->where('project_id', $projectId)
                ->firstOrFail();

    $reply = Replay::create([
        'title_replay' => $request->title_replay,
        'message_replay' => $request->message_replay,
        'ticket_id' => $ticketId,
        'project_id' => $projectId, // Add project_id
        'user_creator' => Auth::id(),
        'created_at' => $request->created_at ?? now(),
        'updated_at' => $request->updated_at ?? now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Reply created successfully',
        'data' => $reply
    ], 201);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreRelies $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
