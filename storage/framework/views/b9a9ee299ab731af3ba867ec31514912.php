<?php $__env->startSection('title', 'Order Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <h2 class="fw-bold mb-4">Order #<?php echo e($order->id); ?></h2>

    <p><strong>Status:</strong> <?php echo e(ucfirst($order->status)); ?></p>
    <p><strong>Total:</strong> $<?php echo e(number_format($order->total, 2)); ?></p>

    <h4 class="mt-4">Items:</h4>
    <ul class="list-group">
        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="list-group-item d-flex justify-content-between">
                <span><?php echo e($item->book->title); ?> (x<?php echo e($item->quantity); ?>)</span>
                <span>$<?php echo e(number_format($item->price * $item->quantity, 2)); ?></span>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>

    <a href="<?php echo e(route('books.index')); ?>" class="btn btn-primary mt-4">Continue Shopping</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Sw 3\myproject\resources\views/orders/show.blade.php ENDPATH**/ ?>