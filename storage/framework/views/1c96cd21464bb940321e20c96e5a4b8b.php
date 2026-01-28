

<?php $__env->startSection('content'); ?>
<div style="max-width:420px;margin:24px auto;background:#fff;padding:20px;border-radius:10px;box-shadow:0 6px 20px rgba(2,6,23,.08)">
    <h2>Create account</h2>
    <?php if($errors->any()): ?>
        <div style="color:#b91c1c;margin-bottom:8px">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>
    <form method="post" action="<?php echo e(route('register')); ?>">
        <?php echo csrf_field(); ?>
        <div style="margin-bottom:8px">
            <label>Name</label>
            <input name="name" value="<?php echo e(old('name')); ?>" style="width:100%;padding:8px;border:1px solid #e6eef6;border-radius:6px" />
        </div>
        <div style="margin-bottom:8px">
            <label>Email</label>
            <input name="email" value="<?php echo e(old('email')); ?>" style="width:100%;padding:8px;border:1px solid #e6eef6;border-radius:6px" />
        </div>
        <div style="margin-bottom:8px">
            <label>Password</label>
            <input name="password" type="password" style="width:100%;padding:8px;border:1px solid #e6eef6;border-radius:6px" />
        </div>
        <div style="margin-bottom:12px">
            <label>Confirm Password</label>
            <input name="password_confirmation" type="password" style="width:100%;padding:8px;border:1px solid #e6eef6;border-radius:6px" />
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center">
            <button type="submit" class="create-btn">Register</button>
            <a href="<?php echo e(route('login')); ?>">Already have an account?</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project\resources\views/auth/register.blade.php ENDPATH**/ ?>