<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CMS</title>
    @vite('resources/css/app.css')
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <a href="/">CMS App</a>
        </div>
        <ul class="navbar-nav">
            <li><a href="/">Home</a></li>
            <li id="posts-nav-link" style="display: none;"><a href="#posts">Posts</a></li>
            <li id="user-management-nav-link" style="display: none;"><a href="#users">User Management</a></li>
            <li id="admin-posts-nav-link" style="display: none;"><a href="#admin-posts">Manage All Posts</a></li>
        </ul>
        <div id="auth-links">
            <!-- Auth links will be rendered by JS -->
        </div>
    </nav>
    <div class="container">
        <div id="app"></div>
    </div>
    @vite('resources/js/app.js')
</body>
</html>
