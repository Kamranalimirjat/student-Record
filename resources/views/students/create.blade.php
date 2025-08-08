<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h2 class="text-center mb-4">Add New Student</h2>

            <!-- ✅ Error Display -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- ✅ Student Form -->
            <form action="{{ route('students.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Name:</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="roll_number" class="form-label">Roll Number:</label>
                    <input type="text" name="roll_number" id="roll_number" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="class" class="form-label">Class:</label>
                    <input type="text" name="class" id="class" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Save</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary w-100 mt-2">Back to List</a>
            </form>

        </div>
    </div>
</div>

<!-- ✅ Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
