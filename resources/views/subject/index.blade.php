<!DOCTYPE html>
<html>

<head>
    <title>Subject Index</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-primary">Subject Details</h1>
            <a href="/subject/create" class="btn btn-outline-primary me-2">Create Subject</a>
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
                    @foreach($subjects as $subject)
                    <tr>
                        <td>{{ $subject->name }}</td>
                        <td>{{ $subject->age }}</td>
                        <td>{{ $subject->grade }}</td>
                        <td>{{ $subject->medium }}</td>
                        <td><a href="/subject/show/{{ $subject->id }}" class="btn btn-outline-primary me-2">View</a></td>
                        <td><a href="/subject/edit/{{ $subject->id }}" class="btn btn-outline-primary me-2">Edit</a></td>
                          <td>
                            <a href="/subject/delete/{{ $subject->id }}" class="btn btn-outline-primary me-2"
                               onclick="return confirm('Are you sure to delete this subject?')">Delete</a>
                          
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <a href="/student" class="btn btn-outline-primary me-2">Student Details</a>
            <a href="/teacher" class="btn btn-outline-primary me-2">Teacher Details</a>
        </div>
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
