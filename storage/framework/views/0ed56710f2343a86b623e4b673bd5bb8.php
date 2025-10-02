<?php $__env->startSection('title', $book->title); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row g-5">
        <!-- الصور الكبيرة / المعاينة -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <img src="<?php echo e(asset('image/' . $book->cover_image)); ?>"
                     alt="<?php echo e($book->title); ?>"
                     class="img-fluid rounded"
                     style="object-fit: contain; max-height: 500px; width: 100%;">
            </div>
        </div>

        <!-- تفاصيل المنتج -->
        <div class="col-md-7">
            <h1 class="fw-bold mb-2"><?php echo e($book->title); ?></h1>
            <p class="text-muted mb-4">by <span class="fw-semibold"><?php echo e($book->author); ?></span></p>

            <div class="mb-3">
                <span class="badge bg-primary me-2"><?php echo e($book->name); ?></span>
                <span class="badge bg-success">Available</span>
            </div>

            <p class="mb-4" style="line-height:1.6;"><?php echo e($book->description); ?></p>

            <div class="d-flex align-items-center mb-4">
                <h2 class="text-danger fw-bold mb-0">$<?php echo e(number_format($book->price, 2)); ?></h2>
                <?php if(isset($book->discount) && $book->discount > 0): ?>
                    <del class="text-muted ms-3">$<?php echo e(number_format($book->original_price, 2)); ?></del>
                    <span class="badge bg-danger ms-2">-<?php echo e($book->discount); ?>%</span>
                <?php endif; ?>
            </div>

            <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="mb-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="book_id" value="<?php echo e($book->id); ?>">

                <div class="d-flex align-items-center mb-4" style="max-width: 220px;">
                    <button class="btn btn-outline-secondary" type="button" onclick="decreaseQuantity()">−</button>
                    <input type="number" name="quantity" id="quantity"
                           class="form-control text-center mx-2"
                           value="1" min="1" style="width: 60px;">
                    <button class="btn btn-outline-secondary" type="button" onclick="increaseQuantity()">+</button>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                </button>
            </form>

            <a href="<?php echo e(route('books.index')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Shop
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    function increaseQuantity() {
        const qty = document.getElementById('quantity');
        qty.value = parseInt(qty.value) + 1;
    }
    function decreaseQuantity() {
        const qty = document.getElementById('quantity');
        if (parseInt(qty.value) > 1) {
            qty.value = parseInt(qty.value) - 1;
        }
    }
</script>
<?php $__env->stopSection(); ?>

<style>

.card img {
    transition: transform 0.3s ease;
}
.card img:hover {
    transform: scale(1.02);
}
</style>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Sw 3\myproject\resources\views/books/show.blade.php ENDPATH**/ ?>