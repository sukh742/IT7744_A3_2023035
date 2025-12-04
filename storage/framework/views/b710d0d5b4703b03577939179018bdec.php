<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Post Details</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="<?php echo e(route('admin.posts.edit', $post->id)); ?>" class="btn btn-sm btn-outline-secondary">Edit Post</a>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-sm btn-outline-secondary ms-2">Back to Posts</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Post: <?php echo e($post->title); ?>

        </div>
        <div class="card-body">
            <h5 class="card-title"><?php echo e($post->title); ?></h5>
            <p class="card-text"><strong>Author:</strong> <?php echo e($post->user->username); ?></p>
            <p class="card-text"><strong>Created At:</strong> <?php echo e($post->created_at->format('d M Y H:i')); ?></p>
            <p class="card-text"><strong>Last Updated:</strong> <?php echo e($post->updated_at->format('d M Y H:i')); ?></p>
            <?php if($post->image_path): ?>
                <div class="mb-3">
                    <img src="<?php echo e(asset('storage/' . $post->image_path)); ?>" alt="Post Image" class="img-fluid" style="max-width: 400px;">
                </div>
            <?php endif; ?>
            <p class="card-text"><?php echo e($post->body); ?></p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp\htdocs\dashboard\7744_Lab7_Sukhbinder\resources\views/admin/posts/show.blade.php ENDPATH**/ ?>