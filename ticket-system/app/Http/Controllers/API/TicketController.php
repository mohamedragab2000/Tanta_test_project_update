<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicket;
use App\Models\Project;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::all();
        return response()->json($tickets, 200);    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTicket  $request)
    {
    $ticket = Ticket::create($request->validated());

        return response()->json([
            'message' => 'Ticket created successfully',
            'ticket' => $ticket
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($ticket)
    {
          $selectedTicket = Ticket::find($ticket);

        if (!$selectedTicket) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        return response()->json($selectedTicket);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTicket  $request, $ticket)
    {
         $selectedTicket = Ticket::find($ticket);

        if (!$selectedTicket) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        $selectedTicket->update($request->validated());

        return response()->json([
            'message' => 'Ticket updated successfully',
            'ticket' => $selectedTicket
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($ticket)
    {
         $selectedTicket = Ticket::find($ticket);

        if (!$selectedTicket) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        $selectedTicket->delete();

        return response()->json(['message' => 'Ticket deleted successfully']);
    }

    public function projectTickets($projectId)
{
    $project = Project::with('tickets')->find($projectId);

    if (!$project) {
        return response()->json(['message' => 'Project not found'], 404);
    }

    return response()->json([
        'project' => $project->only(['id', 'proj_name' , 'description' , 'status']),
        'tickets' => $project->tickets
    ]);
}
public function addTicketToProject(StoreTicket $request, $projectId)
{
    $project = Project::findOrFail($projectId);

    $data = $request->validated();


    if ($request->hasFile('attachment')) {
        $file = $request->file('attachment');
        $filename = time().'_'.$file->getClientOriginalName();
        $path = $file->storeAs('attachments', $filename, 'public');
        $data['attachment'] = $path;
    }

    $data['user_creator'] = Auth::id();
    $data['project_id'] = $project->id;

    $ticket = Ticket::create($data);

    return response()->json([
        'message' => 'Ticket added to project successfully',
        'ticket' => $ticket
    ], 201);
}

}