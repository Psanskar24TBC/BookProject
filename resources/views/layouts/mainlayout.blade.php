<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Page: @yield('title')</title>

</head>
<body>
    <div>
        <ul id="nav">
            <li><a href="/">Home</a></li>
            <li><a href="/books">All Books</a></li>
            <li><a href="/about"> Add New Book</a></li>

        </ul>
    </div>
    <div>
        @yield('content')
    </div>
    <div id="footer">
        <p>Copyright &copy; 2026 My Library. All rights reserved.</p>
    </div>
</body>
</html>