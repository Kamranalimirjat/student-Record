<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            text-align: center;
        }
        table {
            margin: auto;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Student Managment System</h2>

    <!-- ✅ Success Message -->
    @if (session('success'))
        <div class="alert alert-success w-50 mx-auto">
            {{ session('success') }}
        </div>
    @endif

    <!-- ✅ Search Form -->
    <form action="{{ route('students.index') }}" method="GET" class="d-flex justify-content-center mb-3">
        <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control w-25 me-2" placeholder="Search by name or roll number">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <!-- ✅ Add Student Button -->
    <div class="mb-3">
        <a href="{{ route('students.create') }}" class="btn btn-success">Add New Student</a>
    </div>

    <!-- ✅ Student Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped w-75">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Roll Number</th>
                    <th>Class</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $index => $student)
                    <tr>
                        <td>{{ $students->firstItem() + $index }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->roll_number }}</td>
                        <td>{{ $student->class }}</td>
                        <td>
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ✅ Pagination -->
    <div class="d-flex justify-content-center">
        {{ $students->links() }}
    </div>

</div>

<!-- ✅ Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
