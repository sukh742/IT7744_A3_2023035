<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title><?php echo e(env('APP_NAME')); ?></title>
 <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css','resources/js/app.js']); ?>
</head>
<body class="bg-indigo-800 text-slate-900">
<header class="bg-indigo-800 shadow-lg">
<nav class="flex justify-between items-center py-4 px-6">
    <a href="<?php echo e(route('home')); ?>" class="nav-link text-white text-lg font-semibold">Home</a>
    <div class="flex items-center gap-4">
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link text-white">Dashboard</a>
            <a href="<?php echo e(route('profile.edit')); ?>" class="nav-link text-white">Edit Profile</a>
            <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="nav-link text-white bg-transparent border-none cursor-pointer">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="nav-link text-white">Login</a>
            <a href="<?php echo e(route('register')); ?>" class="nav-link text-white">Register</a>
        <?php endif; ?>
    </div>
</nav>
</header>
<main class="py-8 px-4 mx-auto max-w-screen-lg">
<?php echo e($slot); ?>

</main>
</body>
</html>
<?php /**PATH D:\xampp\htdocs\dashboard\7744_Lab7_Sukhbinder\resources\views/components/layout.blade.php ENDPATH**/ ?>