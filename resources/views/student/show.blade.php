<!DOCTYPE html>
<html>

<head>
    <title>Student Detail</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-lg rounded-4">
                    <div class="card-header bg-primary text-white text-center rounded-top-4">
                        <h3>Student Detail</h3>
                    </div>
                    <div class="card-body bg-white">

                        <table class="table table-bordered">
                            <tr>
                                <th>Name</th>
                                <td>{{ $student->name }}</td>
                            </tr>
                            <tr>
                                <th>Age</th>
                                <td>{{ $student->age }}</td>
                            </tr>
                            <tr>
                                <th>Grade</th>
                                <td>{{ $student->grade }}</td>
                            </tr>
                            <tr>
                                <th>Medium</th>
                                <td>{{ $student->medium }}</td>
                            </tr>
                        </table>

                        <div class="text-end">
                            <a href="/student" class="btn btn-secondary">Back</a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS (optional for components) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
