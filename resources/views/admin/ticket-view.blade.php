<!DOCTYPE html>
<html>
<head>
    <title>Ticket Details</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>

<style>
/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #f5f5f5;
    font-family: Arial, sans-serif;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background-color: #2c3e50;
    color: white;
    min-height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    padding-top: 20px;
}

.sidebar h2 {
    padding: 20px;
    background-color: #1a252f;
    margin: 0;
    font-size: 20px;
}

.sidebar a {
    display: block;
    color: white;
    padding: 15px 20px;
    text-decoration: none;
}

.sidebar a:hover {
    background-color: #34495e;
}

/* Main content */
.content {
    margin-left: 270px; /* Push content right */
    padding: 30px;
}
</style>

<body>

{{-- Sidebar --}}
<aside class="sidebar">
    <h2>Admin Portal</h2>

    <a href="{{ route('admin.ticket') }}">Tickets</a>

    <form method="POST" action="{{ route('logout') }}" style="margin-top: 20px;">
        @csrf
        <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
            Logout
        </a>
    </form>
</aside>

{{-- Main Content --}}
<div class="content">

    <h3 class="mb-4">Show Ticket</h3>

    <table class="table table-bordered bg-white">

        <tr>
            <th>ID</th>
            <td>{{ $ticket->id }}</td>
        </tr>

        <tr>
            <th>Created at</th>
            <td>{{ $ticket->created_at }}</td>
        </tr>

        <tr>
            <th>Title</th>
            <td>{{ $ticket->subject }}</td>
        </tr>

        <tr>
            <th>Content</th>
            <td>{{ $ticket->description }}</td>
        </tr>

        <tr>
            <th>Attachments</th>
            <td>
                @if($ticket->attachment)
                    <a href="{{ asset('uploads/tickets/'.$ticket->attachment) }}" target="_blank">View Attachment</a>
                @else
                    No attachment
                @endif
            </td>
        </tr>

        <tr>
            <th>Status</th>
            <td>{{ $ticket->status }}</td>
        </tr>

        <tr>
            <th>Priority</th>
            <td>{{ $ticket->priority }}</td>
        </tr>

        <tr>
            <th>Category</th>
            <td>{{ $ticket->category->name ?? 'Uncategorized' }}</td>
        </tr>

        <tr>
            <th>Author Name</th>
            <td>{{ $ticket->user->name }}</td>
        </tr>

        <tr>
            <th>Author Email</th>
            <td>{{ $ticket->user->email }}</td>
        </tr>

        <tr>
            <th>Assigned To</th>
            <td>{{ $ticket->assigned_to ?? 'Not Assigned' }}</td>
        </tr>

        <tr>
            <th>Comments</th>
            <td>
                @if($ticket->replies->count() > 0)
                    @foreach($ticket->replies as $reply)
                        <p>
                            <strong>{{ $reply->user->name }}</strong>
                            ({{ $reply->created_at }}) <br>
                            {{ $reply->message }}
                        </p>
                        <hr>
                    @endforeach
                @else
                    <p>No comments yet.</p>
                @endif
            </td>
        </tr>

    </table>

    <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>

</div>

</body>
</html>
