<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Social Blog</title>
    <link rel="stylesheet" href="/css/app.css">
    <!-- Quill editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
</head>
<body>
    <nav>
        <a href="/">Home</a> | <a href="/feed">Feed</a> | <a href="/posts">Posts</a>
        <?php if(auth()->guard()->check()): ?>
            | <span>Hi, <?php echo e(auth()->user()->name); ?></span>
            <form method="post" action="<?php echo e(route('logout')); ?>" style="display:inline"><?php echo csrf_field(); ?> <button type="submit">Logout</button></form>
        <?php else: ?>
            | <a href="<?php echo e(route('login')); ?>">Login</a> | <a href="<?php echo e(route('register')); ?>">Register</a>
        <?php endif; ?>
    </nav>
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <script src="/js/app.js"></script>
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>

    
    <?php echo $__env->make('partials.gallery-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH C:\Final Project\resources\views/layouts/app.blade.php ENDPATH**/ ?>