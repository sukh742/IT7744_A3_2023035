<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>CMS</title>
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>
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
    <?php echo app('Illuminate\Foundation\Vite')('resources/js/app.js'); ?>
</body>
</html>
<?php /**PATH D:\xampp\htdocs\dashboard\7744_Lab7_Sukhbinder\resources\views/app.blade.php ENDPATH**/ ?>