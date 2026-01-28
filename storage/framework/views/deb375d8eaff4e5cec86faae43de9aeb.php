

<?php $__env->startSection('content'); ?>
<h1><?php echo e($profile->user->name ?? 'User'); ?></h1>
<?php if($profile->avatar_path): ?>
    <img src="/<?php echo e($profile->avatar_path); ?>" alt="avatar" width="120" />
<?php endif; ?>
<p><?php echo e($profile->bio); ?></p>

<?php if(auth()->guard()->check()): ?>
    <?php if(auth()->id() === $profile->user_id): ?>
        <a href="<?php echo e(route('profiles.edit', $profile)); ?>">Edit Profile</a>
    <?php else: ?>
        <form method="post" action="/api/v1/profiles/<?php echo e($profile->id); ?>/follow">
            <?php echo csrf_field(); ?>
            <button type="submit">Follow / Unfollow</button>
        </form>
    <?php endif; ?>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project\resources\views/profiles/show.blade.php ENDPATH**/ ?>