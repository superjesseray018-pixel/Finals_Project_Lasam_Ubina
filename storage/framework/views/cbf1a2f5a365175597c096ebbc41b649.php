

<?php $__env->startSection('content'); ?>
<h1>Posts</h1>
<?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <article>
        <h2><a href="<?php echo e(route('posts.show', $post)); ?>"><?php echo e($post->title); ?></a></h2>
        <p>By <?php echo e($post->author->name ?? 'Unknown'); ?></p>
    </article>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php echo e($posts->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project\resources\views/posts/index.blade.php ENDPATH**/ ?>