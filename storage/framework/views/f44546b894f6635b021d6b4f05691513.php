

<?php $__env->startSection('content'); ?>
<article>
    <h1><?php echo e($post->title); ?></h1>
    <p>By <?php echo e($post->author->name ?? 'Unknown'); ?></p>
        <?php $images = $post->images; ?>
        <?php if($images->count()): ?>
            <div class="post-gallery">
                <div class="post-main">
                    <img id="main-img" src="/<?php echo e($images->first()->path); ?>" alt="main" />
                </div>
                <div class="post-thumbs">
                    <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button class="thumb-btn"><img src="/<?php echo e($img->path); ?>" alt="thumb" /></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php elseif($post->featured_image): ?>
                <img src="/<?php echo e($post->featured_image); ?>" alt="featured" style="max-width:100%;height:auto;border-radius:10px;" />
        <?php endif; ?>
    <div class="post-content">
        <?php echo $post->content; ?>

    </div>

    <?php if(auth()->guard()->check()): ?>
        <?php if(auth()->id() === $post->user_id): ?>
            <a href="<?php echo e(route('posts.edit', $post)); ?>">Edit</a>
            <form method="post" action="<?php echo e(route('posts.destroy', $post)); ?>" style="display:inline"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button type="submit">Delete</button></form>
        <?php endif; ?>
    <?php endif; ?>
</article>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.post-gallery{display:flex;flex-direction:column;gap:10px}
.post-main img{width:100%;height:auto;border-radius:12px;object-fit:cover}
.post-thumbs{display:flex;gap:8px;overflow:auto}
.post-thumbs img{width:84px;height:84px;object-fit:cover;border-radius:8px;border:2px solid rgba(11,58,40,.04)}
.thumb-btn{background:transparent;border:none;padding:0;cursor:pointer}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
    const main = document.getElementById('main-img');
    document.querySelectorAll('.thumb-btn').forEach(btn=>{
        btn.addEventListener('click', function(){
            const img = this.querySelector('img');
            if(img && main) main.src = img.src;
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('partials.gallery-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->startPush('scripts'); ?>
<script src="/js/gallery.js"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project\resources\views/posts/show.blade.php ENDPATH**/ ?>