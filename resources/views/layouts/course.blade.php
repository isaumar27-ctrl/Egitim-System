<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Egitim-System</title>

    @vite(['resources/css/style.css', 'resources/css/dashboard.css'])

</head>

<body>


    <!-- Shared Header -->

    <header>

        <h1>Egitim-System</h1>

        <nav>

            <a href="/">Home</a>

            <a href="/courses">Courses</a>

            <a href="/contact/create">Contact</a>

            <a href="/login">Login</a>

            <a href="/register">Register</a>

        </nav>

    </header>

    <!-- Individual Page Content -->

    <main>

        @yield('content')

    </main>

    <!-- Shared Footer -->

    <footer>

        <p>&copy; 2026 Egitim-System. All rights reserved.</p>

    </footer>

</body>

</html>