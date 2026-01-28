

<?php $__env->startSection('content'); ?>
<h1>Account created</h1>
<p>Your account was successfully created. Check your email to verify and <a href="<?php echo e(route('login')); ?>">log in</a>.</p>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project\resources\views/auth/register_success.blade.php ENDPATH**/ ?>