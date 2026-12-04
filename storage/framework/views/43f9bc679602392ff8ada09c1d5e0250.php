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
    <?php if(session('success')): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm font-medium text-green-700"><?php echo e(session('success')); ?></div>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if($session): ?>
        <!-- Active Session Banner -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-500">
            <div class="max-w-7xl mx-auto py-6 sm:py-10 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 sm:gap-4">
                    <div class="min-w-0">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-500 text-white text-xs font-bold uppercase tracking-wide px-2.5 sm:px-3 py-1">
                            <span class="h-1.5 w-1.5 rounded-full bg-white animate-pulse flex-shrink-0"></span>
                            Live EaZy Pasabuy
                        </span>
                        <h1 class="mt-2 sm:mt-3 text-xl sm:text-2xl md:text-3xl font-extrabold text-white break-words"><?php echo e($session->title); ?></h1>
                        <p class="mt-1 text-xs sm:text-sm text-blue-100 leading-relaxed">
                            Session date: <?php echo e($session->session_date->format('F j, Y')); ?>

                            <?php if($session->end_datetime): ?>
                                &middot; Until <?php echo e($session->end_datetime->format('M j, g:i A')); ?>

                            <?php endif; ?>
                        </p>
                    </div>
                </div>
                <?php if($session->description): ?>
                    <div class="mt-3 sm:mt-4 rounded-lg sm:rounded-xl bg-white/10 backdrop-blur px-3 sm:px-4 py-2.5 sm:py-3 text-xs sm:text-sm text-blue-50 leading-relaxed">
                        <?php echo e($session->description); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4 sm:mb-6">
                <h2 class="text-base sm:text-lg font-bold text-gray-900">Products</h2>
                <a href="<?php echo e(route('customer.requests.create')); ?>"
                    class="inline-flex items-center justify-center sm:justify-start gap-1.5 rounded-lg bg-orange-600 px-3 sm:px-4 py-2.5 sm:py-2 text-xs sm:text-sm font-bold text-white hover:bg-orange-500 active:bg-orange-700 transition-colors min-h-11 sm:min-h-auto">
                    <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Request Item
                </a>
            </div>

            <?php if($products->isEmpty()): ?>
                <div class="rounded-lg sm:rounded-xl border border-dashed border-gray-300 bg-white p-8 sm:p-12 text-center">
                    <p class="text-sm sm:text-base text-gray-600">No products are available in this session yet. Check back soon!</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="group bg-white rounded-lg sm:rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col h-full hover:shadow-md transition-shadow duration-300">
                            <div class="aspect-square bg-gray-100 overflow-hidden relative">
                                <?php if($product->image): ?>
                                    <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->display_name); ?>" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                                <?php else: ?>
                                    <div class="h-full w-full flex items-center justify-center text-gray-300 bg-gradient-to-br from-gray-200 to-gray-300">
                                        <svg class="h-10 w-10 sm:h-12 sm:w-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z" /></svg>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="p-3 sm:p-4 flex flex-col flex-1">
                                <h3 class="font-semibold text-gray-900 text-xs sm:text-sm md:text-base leading-snug line-clamp-2"><?php echo e($product->display_name); ?></h3>
                                <?php if($product->description): ?>
                                    <p class="mt-1 text-xs text-gray-600 line-clamp-2 flex-1"><?php echo e($product->description); ?></p>
                                <?php else: ?>
                                    <div class="flex-1"></div>
                                <?php endif; ?>
                                <div class="mt-2 sm:mt-3 flex items-end justify-between gap-2">
                                    <span class="text-sm sm:text-base md:text-lg font-extrabold text-orange-600 leading-tight">
                                        PHP <?php echo e(number_format((float) $product->pasabuy_price, 2)); ?>

                                    </span>
                                    <?php if($product->status !== 'available' || ($product->available_quantity !== null && $product->available_quantity <= 0)): ?>
                                        <span class="rounded-full bg-gray-100 px-2 sm:px-3 py-1 text-xs font-bold text-gray-500 whitespace-nowrap">Sold Out</span>
                                    <?php elseif(auth()->user()->isAdmin()): ?>
                                        <span class="rounded-full bg-blue-100 px-2 sm:px-3 py-1 text-xs font-bold text-blue-600 whitespace-nowrap">Admin</span>
                                    <?php else: ?>
                                        <form method="POST" action="<?php echo e(route('cart.add', $product)); ?>" class="w-full sm:w-auto">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit"
                                                class="w-full sm:w-auto inline-flex items-center justify-center sm:justify-start gap-1.5 rounded-lg bg-blue-600 px-2 sm:px-3 py-2 text-xs sm:text-sm font-bold text-white hover:bg-blue-500 active:bg-blue-700 transition-colors min-h-10 sm:min-h-auto">
                                                <svg class="h-3.5 w-3.5 sm:h-3 sm:w-3 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.429M2.25 3l1.5 9h12l1.5-9M5.25 21a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm13.5 0a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" /></svg>
                                                <span class="hidden sm:inline">Add</span>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <!-- No Active Session -->
        <div class="max-w-3xl mx-auto px-4 py-12 sm:py-20 text-center">
            <div class="mx-auto h-14 w-14 sm:h-16 sm:w-16 rounded-2xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                <svg class="h-7 w-7 sm:h-8 sm:w-8 text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            </div>
            <h1 class="mt-3 sm:mt-4 text-lg sm:text-xl font-bold text-gray-900">There is currently no active EaZy Pasabuy session</h1>
            <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">Please check back later or wait for the administrator to open the next session. Follow our page for announcements!</p>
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
<?php /**PATH C:\xampp\htdocs\pasabuy\pasabuy-app\resources\views/customer/home.blade.php ENDPATH**/ ?>