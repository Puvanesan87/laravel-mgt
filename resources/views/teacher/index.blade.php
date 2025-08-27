<!DOCTYPE html>
<html>

<head>
    <title>Teacher Index</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-primary">Teacher Details</h1>
            <a href="/teacher/create" class="btn btn-outline-primary me-2">Create Teacher</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Grade</th>
                        <th>Medium</th>
                        <th colspan="3" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                    <tr>
                        <td>{{ $teacher->name }}</td>
                        <td>{{ $teacher->age }}</td>
                        <td>{{ $teacher->grade }}</td>
                        <td>{{ $teacher->medium }}</td>
                        <td><a href="/teacher/show/{{ $teacher->id }}" class="btn btn-outline-primary me-2">View</a></td>
                        <td><a href="/teacher/edit/{{ $teacher->id }}" class="btn btn-outline-primary me-2">Edit</a></td>
                        <td>
                            <a href="/teacher/delete/{{ $teacher->id }}" class="btn btn-outline-primary me-2"
                               onclick="return confirm('Are you sure to delete this teacher?')">Delete</a>
                          
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <a href="/subject" class="btn btn-outline-primary me-2">Subject Details</a>
            <a href="/student" class="btn btn-outline-primary me-2">Sudent Details</a>
        </div>
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
