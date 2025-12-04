<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Post</h1>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.posts.update', $post->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="<?php echo e(old('title', $post->title)); ?>" required>
        </div>
        <div class="mb-3">
            <label for="body" class="form-label">Body</label>
            <textarea class="form-control" id="body" name="body" rows="5" required><?php echo e(old('body', $post->body)); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="user_id" class="form-label">Author</label>
            <select class="form-control" id="user_id" name="user_id" required>
                <option value="">Select Author</option>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user->id); ?>" <?php echo e(old('user_id', $post->user_id) == $user->id ? 'selected' : ''); ?>><?php echo e($user->username); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="image_path" class="form-label">Post Image</label>
            <?php if($post->image_path): ?>
                <div class="mb-2">
                    <img src="<?php echo e(asset('storage/' . $post->image_path)); ?>" alt="Current Image" style="max-width: 200px;">
                </div>
            <?php endif; ?>
            <input type="file" class="form-control" id="image_path" name="image_path">
            <small class="form-text text-muted">Leave blank to keep current image.</small>
        </div>
        <button type="submit" class="btn btn-primary">Update Post</button>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-secondary">Cancel</a>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\dashboard\7744_Lab7_Sukhbinder\resources\views/admin/posts/edit.blade.php ENDPATH**/ ?>