

<?php $__env->startSection('title', 'Tulis Berita'); ?>

<?php $__env->startSection('content'); ?>
    
    <form method="POST" action="<?php echo e(route('admin.posts.store')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo $__env->make('admin.posts._form', ['post' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\blog-berita\resources\views/admin/posts/create.blade.php ENDPATH**/ ?>