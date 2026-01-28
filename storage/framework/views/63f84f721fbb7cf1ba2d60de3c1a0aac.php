

<?php $__env->startSection('content'); ?>
<div class="container">
    <?php if(auth()->guard()->guest()): ?>
    <aside class="left-card">
        <div style="text-align:center;margin-bottom:12px">
            <h2>Social Blog</h2>
            <p class="muted">Share stories, follow creators, and discover posts.</p>
            <div style="margin-top:10px">
                <a class="create-btn" href="<?php echo e(route('register')); ?>">Get Started</a>
                <a style="margin-left:8px" href="<?php echo e(route('login')); ?>">Log in</a>
            </div>
        </div>

        <hr style="margin:14px 0">
        <div class="muted">Why Social Blog?</div>
        <ul style="list-style:none;padding:0;margin:8px 0">
            <li>Beautiful posts with rich editor</li>
            <li>Follow others and get updates</li>
            <li>Notifications and likes</li>
        </ul>
    </aside>
    <?php endif; ?>

    <section>
        <?php if(auth()->guard()->guest()): ?>
            <div class="stories">
                <?php $__currentLoopData = App\Models\User::limit(6)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="story">
                        <img src="/<?php echo e($story->profile->avatar_path ?? 'storage/avatars/default.svg'); ?>" alt="<?php echo e($story->name); ?>">
                        <div class="muted"><?php echo e(Str::limit($story->name, 12)); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div style="height:16px"></div>
            <div class="muted">Create an account to start posting and following creators.</div>
        <?php else: ?>
            
            <div style="text-align:center;padding:40px">
                <a class="create-btn" href="<?php echo e(route('posts.create')); ?>">Create a New Post</a>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project\resources\views/welcome.blade.php ENDPATH**/ ?>