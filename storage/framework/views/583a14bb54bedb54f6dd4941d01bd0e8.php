<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['post','full' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['post','full' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="card bg-white p-4 rounded-lg shadow-md mb-4">
    <h2 class="font-bold text-xl"><?php echo e($post->title); ?></h2>
    <div class="text-xs mb-2">
        <span>Posted <?php echo e($post->created_at->diffForHumans()); ?> by </span>
        <a href="<?php echo e(route('posts.user', $post->user)); ?>" class="text-blue-500 font-medium">
            <?php echo e($post->user->name ?? 'Unknown'); ?>

        </a>
    </div>

    <?php if($full): ?>
        <p class="text-sm text-gray-700 mb-3"><?php echo e($post->body); ?></p>
    <?php else: ?>
        <p class="text-sm text-gray-700 mb-3"><?php echo e(Str::words($post->body, 15)); ?></p>
        <a href="<?php echo e(route('posts.show', $post)); ?>" class="text-blue-500 font-semibold">Read More →</a>
    <?php endif; ?>

    <?php if(Auth::check() && Auth::id() === $post->user_id): ?>
        <div class="flex gap-2 mt-4">
            <a href="<?php echo e(route('posts.edit', $post)); ?>" class="bg-yellow-500 text-white py-1 px-3 rounded hover:bg-yellow-600">Edit</a>
            <form method="POST" action="<?php echo e(route('posts.destroy', $post)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="bg-red-600 text-white py-1 px-3 rounded hover:bg-red-700">Delete</button>
            </form>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH D:\xampp\htdocs\dashboard\7744_Lab7_Sukhbinder\resources\views/components/postCard.blade.php ENDPATH**/ ?>