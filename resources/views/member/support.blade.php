<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Member Dashboard</title>

    <!-- Bootstrap 4 -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
          integrity="sha384-xO-W8dAyA+iGZJ1z4zD6+v2xQ0z+iT4g6U42e6S00k8+6B+E6J3FzN1x4vT7M0K+9"
          crossorigin="anonymous">

    <!-- DataTables + BS4 styling -->
    <link rel="stylesheet"
          href="https://cdn.datatables.net/v/bs4/dt-1.11.3/datatables.min.css">

    <style>
      /* Reset and Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    background-color: #f5f5f5;
    line-height: 1.6;
}

/* Sidebar Styles */
.sidebar,
nav {
    width: 250px;
    background-color: #2c3e50;
    color: white;
    min-height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
}

.sidebar h2,
nav h2 {
    padding: 20px;
    background-color: #1a252f;
    font-size: 20px;
    font-weight: 600;
    margin: 0;
}

.sidebar ul,
nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar li,
nav li {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar a,
nav a {
    display: block;
    padding: 15px 20px;
    color: white;
    text-decoration: none;
    transition: background-color 0.3s;
}

.sidebar a:hover,
nav a:hover {
    background-color: #34495e;
}

/* Main Content Area */
.main-content,
main {
    margin-left: 250px;
    padding: 30px;
}

/* Page Header */
h1 {
    font-size: 28px;
    color: #333;
    margin-bottom: 30px;
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

/* Table Container */
.table-container,
.dataTables_wrapper {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

/* Controls Area */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
    margin-bottom: 20px;
}

.dataTables_wrapper .dataTables_length {
    float: left;
}

.dataTables_wrapper .dataTables_filter {
    float: right;
}

.dataTables_wrapper .dataTables_length select {
    padding: 6px 12px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    background-color: white;
    margin: 0 8px;
}

.dataTables_wrapper .dataTables_filter input {
    padding: 8px 12px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    margin-left: 8px;
    min-width: 250px;
}

/* Add Ticket Button */
a[href*="Add"],
.add-ticket {
    display: inline-block;
    padding: 8px 16px;
    background-color: #3498db;
    color: white !important;
    text-decoration: none;
    border-radius: 4px;
    font-weight: 500;
    transition: background-color 0.3s;
    margin-bottom: 15px;
}

a[href*="Add"]:hover,
.add-ticket:hover {
    background-color: #2980b9;
}

/* Table Styles */
table.dataTable,
.data-table {
    width: 100% !important;
    border-collapse: collapse;
    margin-top: 15px;
    background: white;
}

table.dataTable thead th,
.data-table thead th {
    background-color: #f8f9fa;
    color: #333;
    font-weight: 600;
    text-align: left;
    padding: 14px 16px;
    border-bottom: 2px solid #dee2e6;
    white-space: nowrap;
    font-size: 14px;
}

table.dataTable tbody td,
.data-table tbody td {
    padding: 14px 16px;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
    font-size: 14px;
    color: #495057;
}

table.dataTable tbody tr:hover,
.data-table tbody tr:hover {
    background-color: #f8f9fa;
}

/* ID Column */
table.dataTable td:first-child,
table.dataTable th:first-child {
    width: 80px;
    text-align: center;
    font-weight: 500;
}

/* Subject/Link Styling */
table.dataTable td a,
.data-table td a {
    color: #3498db;
    text-decoration: none;
    font-weight: 500;
}

table.dataTable td a:hover,
.data-table td a:hover {
    text-decoration: underline;
}

/* Status Column */
table.dataTable td:nth-child(3),
.data-table td:nth-child(3) {
    text-align: center;
}

/* Status Badges */
.badge,
span[class*="status"],
td span {
    display: inline-block;
    padding: 5px 14px;
    border-radius: 14px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.badge-primary,
.status-open,
span:contains("OPEN") {
    background-color: #cfe2ff !important;
    color: #084298 !important;
}

.badge-success,
.status-closed {
    background-color: #d1e7dd !important;
    color: #0a3622 !important;
}

.badge-warning,
.status-pending {
    background-color: #fff3cd !important;
    color: #856404 !important;
}

/* Date Column */
table.dataTable td:nth-child(4),
.data-table td:nth-child(4) {
    color: #6c757d;
    font-size: 13px;
}

/* Action Column */
table.dataTable td:last-child,
table.dataTable th:last-child {
    text-align: center;
    width: 100px;
}

/* View Link */
a[href*="View"],
.view-link {
    color: #3498db !important;
    text-decoration: none;
    font-weight: 500;
    padding: 6px 12px;
    border-radius: 4px;
    transition: background-color 0.3s;
}

a[href*="View"]:hover,
.view-link:hover {
    background-color: #e7f3ff;
    text-decoration: none;
}

/* Footer Info */
.dataTables_info {
    float: left;
    color: #6c757d;
    font-size: 14px;
    padding-top: 10px;
}

/* Pagination */
.dataTables_paginate {
    float: right;
    margin-top: 10px;
}

.dataTables_paginate .paginate_button {
    padding: 8px 12px;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    color: #3498db !important;
    text-decoration: none;
    transition: all 0.3s;
    margin: 0 2px;
    display: inline-block;
    cursor: pointer;
}

.dataTables_paginate .paginate_button:hover {
    background-color: #e9ecef;
}

.dataTables_paginate .paginate_button.current {
    background-color: #3498db !important;
    color: white !important;
    border-color: #3498db;
}

.dataTables_paginate .paginate_button.disabled {
    color: #6c757d !important;
    pointer-events: none;
    opacity: 0.5;
}

/* Clear floats */
.dataTables_wrapper::after {
    content: "";
    display: table;
    clear: both;
}

/* Add Ticket Button */
.btn-primary,
a[href*="Add"],
.add-ticket {
    display: inline-block;
    padding: 10px 20px;
    background-color: #3498db;
    color: white !important;
    text-decoration: none !important;
    border-radius: 5px;
    font-weight: 500;
    font-size: 14px;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
    line-height: 1.5;
    margin-bottom:0.5rem;
}

.btn-primary:hover,
a[href*="Add"]:hover,
.add-ticket:hover {
    background-color: #2980b9;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    transform: translateY(-1px);
}

.btn-primary:active,
a[href*="Add"]:active {
    transform: translateY(0);
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}
/* Responsive */
@media (max-width: 768px) {
    .sidebar,
    nav {
        width: 100%;
        position: relative;
    }
    
    .main-content,
    main {
        margin-left: 0;
    }
    
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        float: none;
        text-align: left;
        margin-bottom: 15px;
    }
    
    .dataTables_wrapper .dataTables_filter input {
        width: 100%;
        margin-left: 0;
        margin-top: 5px;
    }
    
    .dataTables_info,
    .dataTables_paginate {
        float: none;
        text-align: center;
    }
    
    table.dataTable {
        font-size: 12px;
    }
}
    </style>
</head>
<body>
<div class="dashboard-container">

    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar">
        <div class="sidebar-header"><h2>Member Portal</h2></div>

        <ul class="sidebar-menu">
            <li><a href="{{ route('member.support') }}" class="active">Support</a></li>
        </ul>

        <ul class="sidebar-menu">
            <li class="logout-link">
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); this.closest('form').submit();"
                       class="text-light d-block">Logout</a>
                </form>
            </li>
        </ul>
    </aside>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="main-content">
        <div class="header"><h1>My tickets</h1></div>

        <div class="content-card">
            <!-- Add Ticket Button (Bootstrap style) -->
            <a href="{{ route('support.create') }}"
               class="btn btn-primary mb-3">Add Ticket</a>

            <div class="table-responsive">
                <table id="tickets-table" class="table table-striped table-hover" style="width:100%">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                           
                            <th>Subject</th>
                            <th>Description</th>
                          
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64RXX8Ff3BfC9y3D5e5U5T7B6A6+0g3y6F6N8A6g5F2n9C8G7A5F3f0F9F8dE9G2x6L7X8X0P9M0Z1VzP6F5U6"
        crossorigin="anonymous"></script>

<script src="https://cdn.datatables.net/v/bs4/dt-1.11.3/datatables.min.js"></script>

<script>
$(document).ready(function () {
    const ajaxUrl = '{{ route('api.member.tickets.list') }}';

    $('#tickets-table').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: ajaxUrl,
            type: 'GET',
            dataSrc: 'data',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        },
        columns: [
            { data: 'id', width: '5%' },
            {
                data: 'subject',
                render: (data, type, row) => `<a href="/support/${row.id}">${data}</a>`
            },
            {
                data: 'description',
                width: '15%',
                render: (data) => {
                    const cls = 'description-' + data.toLowerCase();
                    return `<span class="ticket-description ${cls}">${data}</span>`;
                }
            },
           
            {
                data: 'status',
                width: '15%',
                render: (data) => {
                    const cls = 'status-' + data.toLowerCase();
                    return `<span class="ticket-status ${cls}">${data}</span>`;
                }
            },
            {
                data: 'priority',
                width: '15%',
                render: (data) => {
                    const cls = 'priority-' + data.toLowerCase();
                    return `<span class="ticket-priority ${cls}">${data}</span>`;
                }
            },
            {
                data: 'created_at',
                width: '20%',
                render: data => new Date(data).toLocaleDateString()
            },
            {
                data: 'id',
                orderable: false,
                searchable: false,
                width: '10%',
                render: id => `<a href="/support/${id}" class="btn btn-sm btn-primary">View</a>`
            }
        ],
        // Bootstrap 4 paging styling
        pagingType: 'full_numbers',
        language: { processing: '<span class="spinner-border spinner-border-sm"></span> Loading...' }
    });
});
</script>
</body>
</html>