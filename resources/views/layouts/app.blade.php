<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Support Ticket System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ route('dashboard') }}">
                🎓 Support Ticket System
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('parents.index') }}">
                            Parents
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('students.index') }}">
                            Students
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('departments.index') }}">
                            Departments
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('staff.index') }}">
                            Staff
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tickets.index') }}">
                            Tickets
                        </a>
                    </li>

                </ul>

            </div>

        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Page Content -->
    <div class="container mt-5">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<footer class="bg-dark text-white text-center mt-5 p-3">

Support Ticket Management System

<br>

Developed using Laravel  & MySQL

<br>

DBMS Project - 2026

</footer>

</body>

</html>