<?php $__env->startSection('title', 'Shopping Cart'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">

    <h2 class="mb-4 fw-bold text-center" style="color: #YOUR_PRIMARY_COLOR;">
        Your Shopping Cart
    </h2>

    <?php if(session('success')): ?>
        <div class="alert alert-success text-center">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($cartItems->isEmpty()): ?>
        <div class="text-center py-5">
            <h4>Your cart is empty!</h4>
            <a href="<?php echo e(route('books.index')); ?>" class="btn btn-lg btn-primary mt-3">
                Browse Books
            </a>
        </div>
    <?php else: ?>
    <div class="row gx-4">
        <div class="col-lg-8">
            <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card mb-4 cart-item-card">
                <div class="row g-0 align-items-center">
                    <div class="col-4 col-md-3 p-3 text-center">
                        <img src="<?php echo e(asset('image/' . $item->book->cover_image)); ?>"
                             class="img-fluid rounded"
                             style="max-height: 150px; object-fit: contain;"
                             alt="<?php echo e($item->book->title); ?>">
                    </div>
                    <div class="col-5 p-3">
                        <h5 class="fw-bold mb-1"><?php echo e($item->book->title); ?></h5>
                        <p class="text-muted mb-2">by <?php echo e($item->book->author); ?></p>
                        <p class="fw-bold" style="color: #YOUR_PRIMARY_COLOR;">
                            $<?php echo e(number_format($item->book->price, 2)); ?>

                        </p>
                        <div class="quantity-controls mt-2 d-flex align-items-center">
                            <button type="button" class="btn btn-sm btn-outline-secondary me-2"
                                    onclick="updateCart(<?php echo e($item->id); ?>, 'decrease')">−</button>
                            <input type="text" readonly id="quantity-<?php echo e($item->id); ?>"
                                   value="<?php echo e($item->quantity); ?>"
                                   class="form-control form-control-sm text-center"
                                   style="width: 50px;">
                            <button type="button" class="btn btn-sm btn-outline-secondary ms-2"
                                    onclick="updateCart(<?php echo e($item->id); ?>, 'increase')">+</button>
                        </div>
                    </div>
                    <div class="col-3 text-center p-3">
                        <p class="mb-3 fw-bold" id="total-<?php echo e($item->id); ?>">
                            $<?php echo e(number_format($item->book->price * $item->quantity, 2)); ?>

                        </p>
                        <form action="<?php echo e(route('cart.remove', $item)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm">
                                Remove
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="col-lg-4">
            <div class="card summary-card shadow-sm">
                <div class="card-body">
                    <h4 class="fw-bold mb-4">Order Summary</h4>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Items:</span>
                        <span><?php echo e($cartItems->sum('quantity')); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Price:</span>
                        <span class="fw-bold" style="color: #YOUR_PRIMARY_COLOR;" id="cart-total">
                            $<?php echo e(number_format($total, 2)); ?>

                        </span>
                    </div>
                    <hr>
                    <div class="d-grid gap-2">
                        <a href="<?php echo e(route('checkout.index')); ?>" class="btn btn-primary">
                            Checkout
                        </a>
                        <a href="<?php echo e(route('books.index')); ?>" class="btn btn-outline-secondary">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function updateCart(itemId, action) {
    fetch(`/cart/update/${itemId}`, {
        method: "PUT",
        headers: {
            "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>",
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ action: action })
    })
    .then(response => response.json())
    .then(data => {
        // تحديث العدد
        document.getElementById("quantity-" + itemId).value = data.quantity;

        // تحديث سعر الكتاب
        document.getElementById("total-" + itemId).innerText = "$" + data.item_total;

        // تحديث الإجمالي بتاع الكارت كله
        document.getElementById("cart-total").innerText = "$" + data.cart_total;
    })
    .catch(error => console.error(error));
}
</script>
<?php $__env->stopSection(); ?>

<style>
.cart-item-card {
    border: none;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transition: 0.25s;
}
.cart-item-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.summary-card {
    border: none;
    border-radius: 8px;
    position: sticky;
    top: 20px;
}
.quantity-controls button {
    min-width: 30px;
    padding: 0 6px;
}
</style>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Sw 3\myproject\resources\views/carts/cart.blade.php ENDPATH**/ ?>