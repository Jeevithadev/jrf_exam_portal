
@if(auth()->check() && in_array(auth()->user()->email, ['madasamykanaga@gmail.com', 'nmmeenaa@gmail.com', 'jeeviigc@gmail.com']))


<!DOCTYPE html>

<html>

<head>

    <title>Database Viewer</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>
        .wrapper {
            display: flex;
            height: 100vh;
        }
        .sidebar {
            width: 20%;
            min-width: 250px;
            max-height: 95vh;
            background: #f8f9fa;
            padding: 15px;
            border-right: 1px solid #dee2e6;
            overflow-y: auto;
        }
        .sidebar a {
            display: block;
            padding: 8px;
            color: #333;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #e9ecef;
            border-radius: 4px;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
            overflow-x: auto;
        }
        table {
            white-space: nowrap;
        }
        .table-container {
    max-height: 85vh;
    overflow-y: auto;
    border: 1px solid #dee2e6;
}
    </style>

</head>

<body>

<div class="wrapper">
    <div class="sidebar">
        <h5 class="mb-3">Tables</h5>
        @foreach ($tableNames as $t)
            <a href="{{ route('jrf.show', ['table' => $t]) }}">{{ $t }}</a>
        @endforeach
    </div>

    <div class="content">
        @isset($table)
            <h4 class="mb-1">Table: {{ $table }}</h4>
            <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('jrf.export', ['table' => $table, 'format' => 'excel']) }}" class="btn btn-outline-success btn-sm">Export Excel</a>
        <a href="{{ route('jrf.export', ['table' => $table, 'format' => 'csv']) }}" class="btn btn-outline-primary btn-sm ms-2">Export CSV</a>
        </div>
            <div class="table-container">
                <table class="table table-bordered table-striped table-sm">
                    <thead class="table-dark">
                        <tr>
                            @foreach ($columns as $col)
                                <th>{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>
                                @foreach ($columns as $col)
                                    <td>{{ $row->$col }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Select a table to view its contents.</p>
        @endisset
    </div>
</div>

        <div class="row m-2 p-2">
            <div class="col-sm-6 d-flex justify-content-center">
            <form method="GET" action="{{ route('backup.database') }}">
                    @csrf
                    <button type="submit" class="btn btn-success">Download epdb Database</button>
                </form>
            </div>
            <div class="col-sm-6 d-flex justify-content-center">
            <form method="GET" action="{{ route('backup.storage') }}">
                    @csrf
                    <button type="submit" class="btn btn-info">Download Zipped Storage Uploads</button>
                </form>
            </div>
            </div>
        
 

</body>

</html>
@else
    <p class="text-center mt-5">You do not have permission to view this page.</p>
@endif