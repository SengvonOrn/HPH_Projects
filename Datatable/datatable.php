<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled DataTable</title>   
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- jQuery and DataTables -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.bootstrap5.min.css" />
    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.bootstrap5.min.js"></script>
    <style>
        /* Custom Table Styling */
        table.dataTable {
            border-collapse: collapse !important;
            border-radius: 10px;
            overflow: hidden;
        }

        /* Header Styling */
        table.dataTable thead {
            background-color: #343a40;
            color: white;
            text-align: center;
        }

        /* Row Hover Effect */
        table.dataTable tbody tr:hover {
            background-color: #f1f1f1 !important;
            cursor: pointer;
        }

        /* Pagination Styling */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 5px;
            padding: 5px 10px;
            margin: 2px;
            background-color: #007bff;
            color: white !important;
            border: none;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: #0056b3 !important;
        }

        /* Search Box */
        .dataTables_filter input {
            border-radius: 5px;
            border: 1px solid #ccc;
            padding: 5px;
        }

        /* Length Menu Dropdown */
        .dataTables_length select {
            border-radius: 5px;
            border: 1px solid #ccc;
            padding: 5px;
        }

        /* Center table */
        .table-container {
            margin: auto;
            max-width: 900px;
        }
    </style>
</head>
<body>

<div class="container mt-5 table-container">
    <h2 class="text-center">Customized DataTable</h2>
    <table class="table table-striped table-hover" id="myTable">
        <thead>
            <tr>
                <th>#</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>1</td><td>John</td><td>Doe</td><td>john.doe@example.com</td></tr>
            <tr><td>2</td><td>Jane</td><td>Smith</td><td>jane.smith@example.com</td></tr>
            <tr><td>3</td><td>Michael</td><td>Johnson</td><td>michael.johnson@example.com</td></tr>
            <tr><td>4</td><td>Emily</td><td>Brown</td><td>emily.brown@example.com</td></tr>
            <tr><td>5</td><td>Chris</td><td>Evans</td><td>chris.evans@example.com</td></tr>
        </tbody>
    </table>
</div>

<!-- Initialize DataTable with settings -->
<script> 
    $(document).ready(function() {
        $('#myTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            lengthMenu: [5, 10, 25, 50],
            pageLength: 5,
            language: {
                search: "🔍 Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries"
            }
        });
    });
</script>

</body>
</html>
