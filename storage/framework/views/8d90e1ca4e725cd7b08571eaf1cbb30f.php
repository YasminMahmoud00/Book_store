<?php $__env->startSection('title', 'All Books'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">

    <!-- عرض كل الكتب -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>All Books</h1>
        <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-primary position-relative">
            <i class="bi bi-cart3"></i> Cart
            <?php if(auth()->user()->carts()->count() > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?php echo e(auth()->user()->carts()->count()); ?>

            </span>
            <?php endif; ?>
        </a>
        <?php endif; ?>
    </div>

    <div class="row">
        <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bookItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-3 mb-4">
            <div class="card book-card h-100">
                <img src="<?php echo e(asset('image/' . $bookItem->cover_image)); ?>"
                     class="card-img-top book-cover"
                     alt="<?php echo e($bookItem->title); ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo e(Str::limit($bookItem->title, 30)); ?></h5>
                    <p class="card-text text-muted"><?php echo e($bookItem->author); ?></p>
                    <p class="card-text text-primary fw-bold">
                        $<?php echo e(number_format($bookItem->price, 2)); ?>

                    </p>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-grid gap-2">
                        <a href="<?php echo e(route('books.show', $bookItem->id)); ?>" class="btn btn-outline-primary">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

</div>

<style>
.book-card img {
    height: 250px;
    object-fit: cover;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Sw 3\myproject\resources\views/books/index.blade.php ENDPATH**/ ?>