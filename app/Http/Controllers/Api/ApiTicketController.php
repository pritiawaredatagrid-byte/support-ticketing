<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;
use Yajra\DataTables\DataTables;
class ApiTicketController extends Controller
{
    // Member
    public function index()
    {
        // Return JSON for DataTables or client apps
        return response()->json(Ticket::with('user')->get());
    }

    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //         'subject' => 'required|string|max:255',
    //         'description' => 'nullable|string',
    //         'priority' => 'nullable|string',
    //     ]);

    //     $data['user_id'] = $request->user()->id ?? null;
    //     $data['status'] = 'open';

    //     $ticket = Ticket::create($data);

    //     return response()->json($ticket, 201);
    // }


    public function getTicketsList(Request $request)
{
    // Fetch ALL tickets for the logged-in user.
    // The browser (DataTables) will handle the pagination and sorting.
    $tickets = Ticket::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc') 
        ->get(); 
 
    // Return the data array wrapped in a 'data' key.
    return response()->json(['data' => $tickets]);
}


}
