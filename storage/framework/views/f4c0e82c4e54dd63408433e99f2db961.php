<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if($session): ?>
        <!-- Active Session Banner -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-500">
            <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-500 text-white text-xs font-bold uppercase tracking-wide px-3 py-1">
                            <span class="h-1.5 w-1.5 rounded-full bg-white animate-pulse"></span>
                            Live EaZy Pasabuy
                        </span>
                        <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-white"><?php echo e($session->title); ?></h1>
                        <p class="mt-1 text-sm text-blue-100">
                            Session date: <?php echo e($session->session_date->format('F j, Y')); ?>

                            <?php if($session->end_datetime): ?>
                                &middot; Until <?php echo e($session->end_datetime->format('M j, g:i A')); ?>

                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="flex items-center gap-2 self-start sm:self-center">
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('home')); ?>" class="rounded-lg bg-white px-4 py-2 text-sm font-bold text-blue-600 hover:bg-blue-50 transition-colors">
                                Go to My Cart
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="rounded-lg bg-white px-4 py-2 text-sm font-bold text-blue-600 hover:bg-blue-50 transition-colors">
                                Sign In to Order
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if($session->description): ?>
                    <div class="mt-4 rounded-xl bg-white/10 backdrop-blur px-4 py-3 text-sm text-blue-50 leading-relaxed">
                        <?php echo e($session->description); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-900">Products</h2>
                <?php if(auth()->guard()->guest()): ?>
                    <span class="text-xs font-semibold text-gray-500">
                        💡 Sign in to add items to your cart
                    </span>
                <?php endif; ?>
            </div>

            <?php if($products->isEmpty()): ?>
                <div class="rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center">
                    <p class="text-gray-500">No products are available in this session yet. Check back soon!</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden hover:shadow-lg transition-shadow">
                            
                            <?php if($product->image): ?>
                                <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->display_name); ?>"
                                    class="h-48 w-full object-cover"/>
                            <?php else: ?>
                                <div class="h-48 w-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                    <svg class="h-12 w-12 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-6-6 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159M9 11.25h.008v.008H9V11.25zm4 0h.008v.008h-.008V11.25zm4 0h.008v.008h-.008V11.25z"/>
                                    </svg>
                                </div>
                            <?php endif; ?>

                            
                            <div class="p-5">
                                <h3 class="font-bold text-gray-900 text-sm truncate"><?php echo e($product->display_name); ?></h3>

                                <?php if($product->description): ?>
                                    <p class="text-xs text-gray-600 mt-1 line-clamp-2"><?php echo e($product->description); ?></p>
                                <?php endif; ?>

                                
                                <div class="mt-3 flex items-baseline gap-1">
                                    <span class="text-xs font-semibold text-gray-400 uppercase">Price</span>
                                    <span class="text-2xl font-extrabold text-orange-600">PHP <?php echo e(number_format($product->pasabuy_price, 2)); ?></span>
                                </div>

                                
                                <div class="mt-3 flex items-center justify-between">
                                    <?php if($product->status !== 'available' || ($product->available_quantity !== null && $product->available_quantity <= 0)): ?>
                                        <span class="text-xs font-semibold text-gray-500">Sold Out</span>
                                    <?php elseif($product->available_quantity !== null): ?>
                                        <span class="text-xs font-semibold text-gray-500"><?php echo e($product->available_quantity); ?> available</span>
                                    <?php else: ?>
                                        <span class="text-xs font-semibold text-green-600">In Stock</span>
                                    <?php endif; ?>

                                    
                                    <?php if(auth()->guard()->check()): ?>
                                        <form method="POST" action="<?php echo e(route('customer.cart.add', $product)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit"
                                                <?php if($product->status !== 'available' || ($product->available_quantity !== null && $product->available_quantity <= 0)): ?>
                                                    disabled
                                                    class="inline-flex items-center gap-1 rounded-lg bg-gray-300 px-3 py-1.5 text-xs font-bold text-gray-500 cursor-not-allowed"
                                                <?php else: ?>
                                                    class="inline-flex items-center gap-1 rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-500 active:scale-95 transition"
                                                <?php endif; ?>>
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.429M2.25 3l1.5 9h12l1.5-9M5.25 21a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm13.5 0a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z"/>
                                                </svg>
                                                Add to Cart
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('login')); ?>"
                                            class="inline-flex items-center gap-1 rounded-lg bg-orange-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-orange-500 active:scale-95 transition">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0zM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                            </svg>
                                            Sign In
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m6 4.5v2.25m3-6v6m3-6v2.25M9 7.5a2.25 2.25 0 0 0-2.25 2.25v.375c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V9.75A2.25 2.25 0 0 0 15 7.5M7.5 7.5H5.25M17.25 7.5H15"/>
                </svg>
                <h3 class="text-lg font-bold text-gray-900 mb-2">No Active Session</h3>
                <p class="text-gray-600 mb-6">There are no active EaZy Pasabuy sessions right now. Check back soon for new deals!</p>
                <?php if(auth()->guard()->guest()): ?>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="<?php echo e(route('login')); ?>" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50">
                            Sign In
                        </a>
                        <a href="<?php echo e(route('register')); ?>" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white hover:bg-blue-500">
                            Create Account
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\pasabuy\pasabuy-app\resources\views/customer/browse.blade.php ENDPATH**/ ?>