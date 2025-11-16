<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketReply;
use App\Models\TicketAttachment;
use App\Models\User;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;
class TicketController extends Controller
{
    public function index()
    {
        $categories = TicketCategory::all();
        return view('admin.ticket', compact('categories'));
    }
    public function getAllTickets(Request $request)
{
    $tickets = Ticket::with(['user', 'category'])
        ->withCount(['replies', 'attachments'])
        ->latest()
        ->get();

    $data = $tickets->map(function ($ticket) {
        return [
            'id'             => $ticket->id,
            'user_name'      => $ticket->user->name ?? 'Deleted User',
            'user_email'     => $ticket->user->email ?? '—',
            'subject'        => $ticket->subject,
            'description'    => Str::limit($ticket->description, 80),
            'category'       => $ticket->category?->name ?? '—',
            'status'         => ucfirst($ticket->status),
            'priority'       => ucfirst($ticket->priority),
            
        ];
    });

    return response()->json(['data' => $data]);
}

public function show($id)
{
    $ticket = Ticket::with(['user', 'category', 'replies.user'])->findOrFail($id);

    return view('admin.ticket-view', compact('ticket'));
}

}

