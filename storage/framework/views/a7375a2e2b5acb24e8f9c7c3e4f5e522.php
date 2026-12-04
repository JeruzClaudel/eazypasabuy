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
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Session Status -->
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wide text-gray-400">Current Active Session</div>
                    <?php if($session): ?>
                        <div class="mt-1 text-lg font-extrabold text-gray-900">
                            <a href="<?php echo e(route('admin.sessions.show', $session)); ?>" class="hover:text-blue-600"><?php echo e($session->title); ?></a>
                        </div>
                        <div class="text-sm text-gray-500">Session date: <?php echo e($session->session_date->format('F j, Y')); ?></div>
                    <?php else: ?>
                        <div class="mt-1 text-lg font-bold text-gray-500">No active session</div>
                        <div class="text-sm text-gray-400">Activate a session to allow customers to start adding items to their carts.</div>
                        <a href="<?php echo e(route('admin.sessions.create')); ?>" class="mt-2 inline-flex items-center rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-500">Create a session</a>
                    <?php endif; ?>
                </div>
                <?php if($session): ?>
                    <div class="flex items-center gap-2 self-start sm:self-center">
                        <a href="<?php echo e(route('admin.carts.index')); ?>" class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-500">View Cart Monitoring</a>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 text-green-700 px-3 py-1 text-xs font-bold uppercase">
                            <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span> Active
                        </span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-gray-400">Registered Customers</div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900"><?php echo e(number_format($totalCustomers)); ?></div>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-gray-400">Products in Active Session</div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900"><?php echo e(number_format($productsInSession)); ?></div>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-gray-400">Customers with Cart Items</div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900"><?php echo e(number_format($customersWithCartItems)); ?></div>
                </div>
                <a href="<?php echo e(route('admin.requests.index')); ?>" class="rounded-2xl border border-yellow-100 bg-yellow-50 shadow-sm p-5 hover:shadow-md transition-shadow cursor-pointer">
                    <div class="text-xs font-semibold uppercase text-yellow-600">Pending Item Requests</div>
                    <div class="mt-2 text-3xl font-extrabold text-yellow-700"><?php echo e(number_format($pendingRequests)); ?></div>
                    <div class="text-xs text-yellow-600 mt-2 font-semibold">Review now →</div>
                </a>
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-gray-400">Total Requested Qty</div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900"><?php echo e(number_format($totalRequestedQty)); ?></div>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-blue-50 shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-blue-500">Est. EaZy Pasabuy Sales (cart-based)</div>
                    <div class="mt-2 text-3xl font-extrabold text-blue-700">PHP <?php echo e(number_format($estimatedSales, 2)); ?></div>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-orange-50 shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-orange-500">Actual Purchase Cost</div>
                    <div class="mt-2 text-3xl font-extrabold text-orange-700">PHP <?php echo e(number_format($actualPurchaseCost, 2)); ?></div>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-green-50 shadow-sm p-5 col-span-2 md:col-span-2">
                    <div class="text-xs font-semibold uppercase text-green-600">Est. Gross Profit</div>
                    <div class="mt-2 text-3xl font-extrabold text-green-700">PHP <?php echo e(number_format($estimatedGrossProfit, 2)); ?></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Cart Activity -->
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <h3 class="font-bold text-gray-900">Recent Cart Activity</h3>
                    <?php if($recentCarts->isEmpty()): ?>
                        <p class="mt-3 text-sm text-gray-400">No cart activity yet.</p>
                    <?php else: ?>
                        <ul class="mt-3 divide-y divide-gray-100">
                            <?php $__currentLoopData = $recentCarts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="py-2 flex items-center justify-between gap-2 text-sm">
                                    <div class="min-w-0">
                                        <span class="font-semibold text-gray-800"><?php echo e($item->cart->user->facebook_name); ?></span>
                                        <span class="text-gray-400">added</span>
                                        <span class="text-gray-700"><?php echo e($item->product->display_name); ?></span>
                                        <span class="text-gray-400">&times;<?php echo e($item->quantity); ?></span>
                                        <div class="text-xs text-gray-400"><?php echo e($item->updated_at->diffForHumans()); ?></div>
                                    </div>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Top Requested Products -->
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <h3 class="font-bold text-gray-900">Highest Requested Products</h3>
                    <?php if($topProducts->isEmpty()): ?>
                        <p class="mt-3 text-sm text-gray-400">No requests yet.</p>
                    <?php else: ?>
                        <ul class="mt-3 space-y-2">
                            <?php $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex items-center gap-3">
                                    <span class="flex-1 text-sm text-gray-800"><?php echo e($tp->product_name); ?></span>
                                    <span class="rounded-full bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1"><?php echo e($tp->total_qty); ?> pcs</span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Purchase Tracking Summary -->
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <h3 class="font-bold text-gray-900">Purchase Tracking Summary</h3>
                    <?php if($recentPurchases->isEmpty()): ?>
                        <p class="mt-3 text-sm text-gray-400">No purchases recorded yet.</p>
                    <?php else: ?>
                        <ul class="mt-3 divide-y divide-gray-100">
                            <?php $__currentLoopData = $recentPurchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="py-2 flex items-center justify-between text-sm">
                                    <div>
                                        <span class="font-semibold text-gray-800"><?php echo e($purchase->product->display_name); ?></span>
                                        <span class="text-gray-400">&times;<?php echo e($purchase->quantity_purchased); ?></span>
                                        <div class="text-xs text-gray-400">by <?php echo e($purchase->recorder->username); ?> &middot; <?php echo e($purchase->purchased_at->format('M j, g:i A')); ?></div>
                                    </div>
                                    <span class="font-bold text-orange-600">PHP <?php echo e(number_format((float) $purchase->total_purchase_cost, 2)); ?></span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Session Status & Dates -->
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <h3 class="font-bold text-gray-900">Session Status</h3>
                    <?php if($session): ?>
                        <dl class="mt-3 space-y-2 text-sm">
                            <div class="flex justify-between"><dt class="text-gray-500">Title</dt><dd class="font-semibold text-gray-800"><?php echo e($session->title); ?></dd></div>
                            <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd class="font-semibold text-green-600 capitalize"><?php echo e($session->status); ?></dd></div>
                            <div class="flex justify-between"><dt class="text-gray-500">Session Date</dt><dd class="font-semibold text-gray-800"><?php echo e($session->session_date->format('F j, Y')); ?></dd></div>
                            <?php if($session->start_datetime): ?>
                                <div class="flex justify-between"><dt class="text-gray-500">Starts</dt><dd class="font-semibold text-gray-800"><?php echo e($session->start_datetime->format('M j, Y g:i A')); ?></dd></div>
                            <?php endif; ?>
                            <?php if($session->end_datetime): ?>
                                <div class="flex justify-between"><dt class="text-gray-500">Ends</dt><dd class="font-semibold text-gray-800"><?php echo e($session->end_datetime->format('M j, Y g:i A')); ?></dd></div>
                            <?php endif; ?>
                        </dl>
                    <?php else: ?>
                        <p class="mt-3 text-sm text-gray-400">No session is currently active.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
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
<?php /**PATH C:\xampp\htdocs\pasabuy\pasabuy-app\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>