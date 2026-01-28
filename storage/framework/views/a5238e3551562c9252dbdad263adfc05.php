

<?php $__env->startSection('content'); ?>
<div class="container">
    <aside class="left-card">
        <div class="profile-small">
            <img src="/<?php echo e(optional($user->profile)->avatar_path ?? 'storage/avatars/default.svg'); ?>" alt="avatar">
            <div>
                <div style="font-weight:700"><?php echo e($user->name); ?></div>
                <div class="muted"><?php if(optional($user->profile)->bio): ?><?php echo e(Str::limit(optional($user->profile)->bio, 60)); ?><?php else: ?> Add a bio <?php endif; ?></div>
                <div style="margin-top:8px"><a class="create-btn" href="/posts/create">Create Post</a></div>
            </div>
        </div>

        <hr style="margin:14px 0">
        <div class="muted">Suggestions</div>
        <ul style="list-style:none;padding:0;margin:8px 0">
            <?php $__currentLoopData = $stories->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li style="margin:8px 0"><a href="<?php echo e(route('profiles.show', $s->profile ?? $s)); ?>"><?php echo e($s->name); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </aside>

    <section>
        <div class="stories" aria-hidden="false">
            <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="story">
                    <img src="/<?php echo e(optional($story->profile)->avatar_path ?? 'storage/avatars/default.svg'); ?>" alt="<?php echo e($story->name); ?>">
                    <div class="muted"><?php echo e(Str::limit($story->name, 12)); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div style="height:16px"></div>

        <div class="feed">
            <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="post-card">
                    <div class="post-card post-card-inner post-card">
                        <div class="post-card post-media">
                            <?php if($post->featured_image): ?>
                                <img src="/<?php echo e($post->featured_image); ?>" alt="<?php echo e($post->title); ?>">
                            <?php else: ?>
                                <div class="muted">No image</div>
                            <?php endif; ?>
                        </div>
                        <div class="post-body">
                            <div class="post-meta">
                                <img src="/<?php echo e(optional($post->author->profile)->avatar_path ?? 'storage/avatars/default.svg'); ?>" alt="<?php echo e($post->author->name); ?>">
                                <div>
                                    <div style="font-weight:600"><?php echo e($post->author->name); ?></div>
                                    <div class="muted"><?php echo e($post->created_at->diffForHumans()); ?></div>
                                </div>
                            </div>
                            <div class="post-title"><?php echo e(Str::limit($post->title, 80)); ?></div>
                            <div class="muted"><?php echo e(Str::limit(strip_tags($post->content), 120)); ?></div>
                        </div>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project\resources\views/dashboard/auth.blade.php ENDPATH**/ ?>