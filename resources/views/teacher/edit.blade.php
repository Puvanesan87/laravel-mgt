
<!DOCTYPE html>
<html>

<head>
    <title>Teacher Edit</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card shadow rounded-4">
                    <div class="card-header bg-warning text-dark text-center rounded-top-4">
                        <h3>Edit Teacher</h3>
                    </div>
                    <div class="card-body">
                        <form action="/teacher/update/{{ $teacher->id }}" method="post">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="form-control" placeholder="Enter name">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Age</label>
                                <input type="text" name="age" value="{{ old('age', $teacher->age) }}" class="form-control" placeholder="Enter age">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Grade</label>
                                <input type="text" name="grade" value="{{ old('grade', $teacher->grade) }}" class="form-control" placeholder="Enter grade">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Medium</label>
                                <input type="text" name="medium" value="{{ old('medium', $teacher->medium) }}" class="form-control" placeholder="Enter medium">
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary w-50 me-2">Update</button>
                                <a href="/teacher" class="btn btn-secondary w-50">Back</a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS for alert dismiss -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
