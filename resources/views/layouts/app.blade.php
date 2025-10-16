<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>School System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('students.index') }}">School</a>
    <div>
      <a class="nav-link d-inline text-light" href="{{ route('students.index') }}">Students</a>
      <a class="nav-link d-inline text-light" href="{{ route('courses.index') }}">Courses</a>
      <a class="nav-link d-inline text-light" href="{{ route('enrollments.index') }}">Enrollments</a>
    </div>
  </div>
</nav>

<div class="container">
  @yield('content')
</div>

</body>
</html>
