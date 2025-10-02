<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>

<!-- Hero Section -->
<div class="py-5 text-center text-white position-relative"
     style="background: url('<?php echo e(asset('image/library-bg.jpg')); ?>') center/cover no-repeat; min-height: 350px;">

    <!-- Layer غامق فوق الخلفية عشان النص يبان -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.6);"></div>

    <!-- المحتوى -->
    <div class="position-relative">
        <h1 class="display-3 fw-bold">Welcome to Our Library</h1>
        <p class="lead">Discover, Read, and Enjoy Your Favorite Books</p>
        <a href="<?php echo e(route('books.index')); ?>" class="btn btn-primary btn-lg me-2">Browse Books</a>
        <a href="<?php echo e(route('books.index')); ?>" class="btn btn-outline-light btn-lg">Best Sellers</a>
    </div>
</div>

<!-- New Arrivals Section -->
<div class="container mt-5">
    <h2 class="mb-4 fw-bold border-bottom pb-2">New Arrivals</h2>
    <div class="row">
        <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4 mb-4">
            <div class="card book-card h-100 shadow-sm border-0">
                <img src="<?php echo e(asset('image/' . $book->cover_image)); ?>"
                     class="card-img-top book-cover"
                     alt="<?php echo e($book->title); ?>"
                     style="height: 280px; object-fit: cover;">

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold"><?php echo e($book->title); ?></h5>
                    <p class="card-text text-muted mb-1"><?php echo e($book->author); ?></p>
                    <p class="card-text small"><?php echo e(Str::limit($book->description, 90)); ?></p>
                    <p class="card-text text-primary fw-bold mt-auto">$<?php echo e(number_format($book->price, 2)); ?></p>
                </div>

                <div class="card-footer bg-white border-0 text-center">
                    <a href="<?php echo e(route('books.show', $book)); ?>" class="btn btn-outline-primary btn-sm w-100">View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Sw 3\myproject\resources\views/home.blade.php ENDPATH**/ ?>