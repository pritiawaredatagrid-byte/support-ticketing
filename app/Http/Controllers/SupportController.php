<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketReply;
use App\Models\TicketAttachment;
use App\Models\User;
use App\Notifications\NewTicketNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupportController extends Controller
{
    public function index()
    {
        $categories = TicketCategory::all();
        return view('member.support', compact('categories'));
    }

    public function create()
    {
        $categories = TicketCategory::all();
        return view('member.support-ticket', compact('categories'));
    }

    public function store(Request $request)
{
    $request->validate([
        'category_id' => 'required|exists:ticket_categories,id',
        'subject'=> 'required|string|max:255',
        'description' => 'required|string',
        'priority'=> 'required|in:low,medium,high,urgent',
        // 1. MAKE COMMENT REQUIRED to guarantee a reply is created
        'comment'=> 'required|string', 
        'attachments.*' => 'nullable|file|max:2048'
    ]);

    DB::beginTransaction();

    try {

        // 1️⃣ Create Ticket
        $ticket = Ticket::create([
            'user_id'=> auth()->id(),
            'category_id' => $request->category_id,
            'subject' => $request->subject,
            'description' => $request->description, // The admin sees this description
            'priority' => $request->priority,
            'status'=> 'open',
        ]);

        // 2️⃣ Create First Reply (Guaranteed now because 'comment' is required)
        $reply = TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id'=> auth()->id(),
            'message'=> $request->comment, // <-- ONLY using comment
            'is_internal' => false,
        ]);
        
        // 3️⃣ Attachments
        if ($request->hasFile('attachments')) {

            foreach ($request->file('attachments') as $file) {

                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('ticket_attachments', $fileName, 'public');

                TicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    // Now $reply->id is guaranteed to be set
                    'reply_id' => $reply->id, 
                    'file_name' => $fileName,
                    'file_path' => "storage/$filePath",
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        DB::commit();
        $admins = User::where('role', 'admin')->get(); // Adjust role logic as per your app

        foreach ($admins as $admin) {
            $admin->notify(new NewTicketNotification($ticket, auth()->user()));
        }
        return redirect()
            ->route('member.support')
            ->with('success', 'Ticket created successfully');

    } catch (\Exception $e) {

        DB::rollBack();
        return back()->with('error', 'Error: '.$e->getMessage());
    }
}


}
