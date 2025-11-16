<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Support Ticket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f1f5f9;
        color: #333;
    }

    .dashboard-container {
        display: flex;
    }

    /* Sidebar */
    .sidebar {
        width: 250px;
        background: #1e293b;
        color: #fff;
        padding: 20px 0;
        position: fixed;
        height: 100vh;
        overflow-y: auto;
    }

    .sidebar-header {
        padding: 0 20px 30px;
        border-bottom: 1px solid #334155;
        margin-bottom: 20px;
    }

    .sidebar-header h2 {
        font-size: 20px;
        font-weight: 600;
    }

    .sidebar-menu {
        list-style: none;
        padding-left: 0;
    }

    .sidebar-menu li {
        margin-bottom: 5px;
    }

    .sidebar-menu a {
        display: block;
        padding: 12px 20px;
        color: #cbd5e1;
        text-decoration: none;
        transition: all 0.2s;
        border-left: 3px solid transparent;
    }

    .sidebar-menu a:hover,
    .sidebar-menu a.active {
        background: #334155;
        color: #fff;
        border-left-color: #3b82f6;
    }

    /* Main Content */
    .main-content {
        margin-left: 270px;
        padding: 40px;
       width: 100%;
    }

    /* Wider Form Card */
    .form-card {
        background: #ffffff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0px 4px 16px rgba(0, 0, 0, 0.08);
        max-width: 900px;   /* WIDER */
        width: 100%;        /* FULL WIDTH */
        margin: auto;
    }

    .form-label {
        font-weight: 600;
    }

    /* Bigger Inputs */
    .form-control, .form-select {
        height: 50px;
        font-size: 16px;
        padding: 10px 15px;
        border-radius: 8px;
    }

    textarea.form-control {
        height: auto;
        min-height: 120px;
        padding: 15px;
    }

    /* Submit Button */
    .btn-primary {
        background-color: #3b82f6;
        border: none;
        padding: 12px;
        font-size: 18px;
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background-color: #2563eb;
    }
</style>

</head>

<body>

    <div class="dashboard-container">

        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Member Portal</h2>
            </div>

            <ul class="sidebar-menu">
                <li><a href="{{ route('member.support') }}" class="active">Support</a></li>
            </ul>

            <ul class="sidebar-menu">
                <li class="logout-link">
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
                    </form>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <div class="main-content">

            <h2 class="mb-4 text-center fw-bold">Create Support Ticket</h2>

            <div class="form-card">

                <form action="{{route('support.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Subject (maps to 'subject' column) -->
<div class="mb-3">
    <label class="form-label">Ticket Title <span class="text-danger">*</span></label>
    <input type="text" name="subject" class="form-control" placeholder="Enter issue title" value="{{ old('subject') }}" required>
</div>

<!-- Description -->
<div class="mb-3">
    <label class="form-label">Ticket Description <span class="text-danger">*</span></label>
    <textarea name="description" class="form-control" rows="4" placeholder="Describe the issue..." required>{{ old('description') }}</textarea>
</div>

<!-- Category -->
<div class="mb-3">
    <label class="form-label">Category <span class="text-danger">*</span></label>
    <select name="category_id" class="form-control" required>
    <option value="">Select Category</option>
    @foreach($categories as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
    @endforeach
</select>
</div>

<!-- Status -->
<div class="mb-3">
    <label class="form-label">Status <span class="text-danger">*</span></label>
    <input type="text" name="status" class="form-control"  value="Open" readonly>
</div>



<!-- Priority -->
<div class="mb-3">
    <label class="form-label">Priority <span class="text-danger">*</span></label>
    <select name="priority" class="form-select" required>
        <option value="">Select Priority</option>
        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
        <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
        <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
    </select>
</div>

<!-- Comments -->
<div class="mb-3">
    <label class="form-label">Additional Comments</label>
    <textarea name="comment" class="form-control" rows="3" placeholder="Add comments if any...">{{ old('comments') }}</textarea>
</div>

<!-- Attachments -->
<div class="mb-4">
    <label class="form-label">Attachments</label>
    <input type="file" name="attachments[]" class="form-control" multiple>
</div>

<!-- Submit Button -->
<button class="btn btn-primary w-100" type="submit">
    Submit Ticket
</button>


                </form>

            </div>

        </div>
    </div>

</body>

</html>
