

<?php $__env->startSection('content'); ?>
<div class="container">
  <div class="post-create-card">
      <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
      <h2 style="margin:0">Create Post</h2>
      <a href="<?php echo e(route('home')); ?>" class="muted">Cancel</a>
    </header>

    <?php if($errors->any()): ?>
      <div class="errors" style="margin-bottom:12px">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="muted" style="color:#b00020"><?php echo e($error); ?></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    <?php endif; ?>

    <form id="post-create-form" method="post" action="<?php echo e(route('posts.store')); ?>" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="field">
        <label class="muted">Title</label>
        <input name="title" value="<?php echo e(old('title')); ?>" placeholder="Write a short, catchy title" class="input" />
      </div>

      <div class="field image-uploader">
        <label class="muted">Featured Image</label>
        <div class="image-preview" id="image-preview">
          <img src="/storage/featured_placeholder.svg" alt="preview" id="preview-img">
          <button type="button" class="remove-image muted" id="remove-image" style="display:none">Remove</button>
        </div>
        <input type="file" name="images[]" id="featured_image" accept="image/*" multiple class="input-file" />
        <div class="muted" style="margin-top:6px">JPEG/PNG recommended. Max 5MB.</div>
      </div>

      <div class="field">
        <label class="muted">Content</label>
        <div id="quill-editor" style="height:260px;border-radius:10px;border:1px solid rgba(11,58,40,.06);overflow:hidden"></div>
        <textarea name="content" id="content" style="display:none"><?php echo e(old('content')); ?></textarea>
      </div>

      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px">
        <div class="muted">Preview will show on publish</div>
        <button type="submit" class="create-btn">Publish</button>
      </div>
    </form>
  </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
.post-create-card{background:var(--card);padding:18px;border-radius:12px;box-shadow:0 8px 24px rgba(11,58,40,.06);border:1px solid rgba(198,156,46,.04)}
.post-create-card .field{margin-bottom:12px}
.post-create-card .input{width:100%;padding:10px;border-radius:8px;border:1px solid rgba(11,58,40,.06);background:#fff}
.image-uploader{display:flex;flex-direction:column;gap:8px}
.image-preview{width:100%;height:330px;background:#f7fff9;border-radius:10px;border:1px dashed rgba(11,58,40,.06);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
.image-preview img{width:100%;height:100%;object-fit:cover}
.input-file{margin-top:6px}
.remove-image{position:absolute;top:10px;right:10px;background:rgba(255,255,255,.85);border-radius:8px;padding:6px 8px;border:1px solid rgba(11,58,40,.04);cursor:pointer}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="/js/post-create.js"></script>
<script>
  var quill = new Quill('#quill-editor', { theme: 'snow' });
  var old = document.getElementById('content').value;
  if (old) { quill.root.innerHTML = old; }
  document.getElementById('post-create-form').addEventListener('submit', function() {
    document.getElementById('content').value = quill.root.innerHTML;
  });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project\resources\views/posts/create.blade.php ENDPATH**/ ?>