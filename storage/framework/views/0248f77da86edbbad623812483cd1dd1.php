

<?php $__env->startSection('content'); ?>
<div class="container">
    <section style="grid-column:1/-1">
        <div class="stories">
            <?php $__currentLoopData = App\Models\User::limit(8)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="story">
                    <img src="/<?php echo e($story->profile->avatar_path ?? 'storage/avatars/default.svg'); ?>" alt="<?php echo e($story->name); ?>">
                    <div class="muted"><?php echo e(Str::limit($story->name, 12)); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div style="height:18px"></div>

        <div class="feed modern-feed">
            <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $firstImage = $post->images->first(); $imageCount = $post->images->count(); ?>
                <article class="post-card modern-post" data-post-id="<?php echo e($post->id); ?>">
                    
                    <?php if(isset($post->id)): ?>
                        <script type="application/json" id="post-meta-<?php echo e($post->id); ?>">{"id":<?php echo e($post->id); ?>}</script>
                    <?php endif; ?>
                    <header class="post-header">
                        <div style="display:flex;align-items:center;gap:12px">
                            <img class="avatar" src="/<?php echo e($post->author->profile->avatar_path ?? 'storage/avatars/default.svg'); ?>" alt="<?php echo e($post->author->name); ?>">
                            <div>
                                <div class="author-name"><?php echo e($post->author->name); ?></div>
                                <div class="muted small"><?php echo e($post->created_at->diffForHumans()); ?></div>
                            </div>
                        </div>
                        <div>
                            <a href="<?php echo e(route('profiles.show', $post->author->profile ?? $post->author)); ?>" class="muted">View</a>
                        </div>
                    </header>

                    <?php $imagesJson = $post->images->pluck('path')->map(fn($p) => '/'.$p)->values()->toArray(); ?>
                    <div class="post-media modern-media" data-images='<?php echo json_encode($imagesJson, 15, 512) ?>'>
                        <?php if($firstImage): ?>
                            <img src="/<?php echo e($firstImage->path); ?>" alt="<?php echo e($post->title); ?>">
                            <?php if($imageCount > 1): ?>
                                <div class="image-count"><?php echo e($imageCount); ?> <span>+</span></div>
                            <?php endif; ?>
                        <?php elseif($post->featured_image): ?>
                            <img src="/<?php echo e($post->featured_image); ?>" alt="<?php echo e($post->title); ?>">
                        <?php else: ?>
                            <img src="/storage/featured_placeholder.svg" alt="placeholder">
                        <?php endif; ?>
                        <?php if($imageCount > 1): ?>
                            <button class="carousel-prev" aria-label="Previous">‹</button>
                            <button class="carousel-next" aria-label="Next">›</button>
                        <?php endif; ?>
                    </div>

                    <div class="post-body modern-body">
                        <div class="post-actions">
                            <div class="left-actions">
                                <button class="icon-btn like-btn" title="Like post"> 
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 21s-7-4.35-9.5-7.04C-1.1 9.97 4 4 12 8c8-4 13.1 1.97 9.5 5.96C19 16.65 12 21 12 21z" stroke="#0b3b28" stroke-width="1" fill="rgba(198,156,46,0.06)"/></svg>
                                </button>
                                <a class="icon-btn muted" href="<?php echo e(route('posts.show', $post)); ?>">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 15v4a1 1 0 0 1-1 1H6l-4-4V6a1 1 0 0 1 1-1h4" stroke="#0b3b28" stroke-width="1.2"/></svg>
                                </a>
                                <button class="icon-btn muted">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12h16M4 6h16M4 18h10" stroke="#0b3b28" stroke-width="1.2"/></svg>
                                </button>
                            </div>
                            <div class="right-actions">
                                <button class="icon-btn muted">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" stroke="#0b3b28" stroke-width="1.2"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="likes-count muted"><?php echo e($post->likes()->count()); ?> likes</div>
                        <div class="post-title"><a href="<?php echo e(route('posts.show', $post)); ?>"><?php echo e(Str::limit($post->title,120)); ?></a></div>
                        <div class="post-excerpt muted"><?php echo e(Str::limit(strip_tags($post->content),160)); ?></div>

                        
                        <div class="comments-preview">
                            <?php $__currentLoopData = $post->comments()->latest()->take(2)->get()->reverse(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="comment-row"><strong><?php echo e($comment->author->name ?? 'Someone'); ?></strong> <span class="muted"><?php echo e(Str::limit($comment->content, 120)); ?></span></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if($post->comments()->count() > 2): ?>
                                <div class="muted small">View all <?php echo e($post->comments()->count()); ?> comments</div>
                            <?php endif; ?>
                        </div>

                        
                        <div class="quick-comment">
                            <?php if(auth()->guard()->check()): ?>
                                <input class="quick-input" placeholder="Add a comment..." data-post-id="<?php echo e($post->id); ?>">
                                <button class="quick-send muted" data-post-id="<?php echo e($post->id); ?>">Post</button>
                            <?php else: ?>
                                <a href="<?php echo e(route('login')); ?>" class="muted">Log in to comment</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div style="margin-top:18px"><?php echo e($posts->links('pagination::simple-default')); ?></div>
    </section>
</div>

<?php $__env->startPush('scripts'); ?>
<script src="/js/feed-actions.js"></script>
<script src="/js/gallery.js"></script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project\resources\views/feed.blade.php ENDPATH**/ ?>