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
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div class="flex items-start gap-3">
                <a href="<?php echo e(route('admin.sessions.index')); ?>" class="mt-1 text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                </a>
                <div>
                    <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight"><?php echo e($session->title); ?></h2>
                    <p class="mt-0.5 text-sm text-gray-500">
                        <?php echo e($session->session_date->format('F j, Y')); ?>

                        &middot; Created by <span class="font-medium"><?php echo e($session->creator->username); ?></span>
                        &middot; <?php echo e($session->created_at->format('M j, Y')); ?>

                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <?php echo $__env->make('admin.sessions.partials.status-badge', ['status' => $session->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <a href="<?php echo e(route('admin.sessions.edit', $session)); ?>"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3.5 py-1.5 text-xs font-bold text-gray-700 hover:bg-gray-50 transition-colors shadow-sm">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/></svg>
                    Edit
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            
            <?php if(session('success')): ?>
                <div class="flex items-center gap-3 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm font-medium text-green-700">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="flex items-start gap-3 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    <svg class="h-4 w-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                    <div><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                </div>
            <?php endif; ?>

            
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50 px-5 py-3.5">
                    <h3 class="text-xs font-bold uppercase tracking-wide text-gray-500">Session Workflow</h3>
                </div>
                <div class="px-5 py-5">
                    <?php if($session->status === 'upcoming'): ?>
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-gray-600">This session is <strong>upcoming</strong>. Add products, then activate it so customers can start adding items to their carts.</p>
                            </div>
                            <div class="flex flex-wrap gap-2 shrink-0">
                                <form method="POST" action="<?php echo e(route('admin.sessions.status', $session)); ?>"
                                    onsubmit="return confirm('Activate this session? Customers will be able to add items to their carts.')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <input type="hidden" name="status" value="active"/>
                                    <button class="inline-flex items-center gap-2 rounded-xl bg-green-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-green-500 shadow-sm transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z"/></svg>
                                        Activate Session
                                    </button>
                                </form>
                                <form method="POST" action="<?php echo e(route('admin.sessions.status', $session)); ?>"
                                    onsubmit="return confirm('Close this session directly?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <input type="hidden" name="status" value="closed"/>
                                    <button class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-bold text-gray-600 hover:bg-gray-50 transition-colors">Close</button>
                                </form>
                            </div>
                        </div>

                    <?php elseif($session->status === 'active'): ?>
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100">
                                    <span class="h-3 w-3 rounded-full bg-green-500 animate-pulse"></span>
                                </div>
                                <div>
                                    <div class="font-bold text-green-700">Session is live</div>
                                    <div class="text-sm text-gray-500">Customers can browse products and add items to their carts</div>
                                </div>
                            </div>
                            <form method="POST" action="<?php echo e(route('admin.sessions.status', $session)); ?>"
                                onsubmit="return confirm('Close this session? Customer carts will be locked and prices snapshotted.')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <input type="hidden" name="status" value="closed"/>
                                <button class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-bold text-white hover:bg-gray-700 shadow-sm transition-colors">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 7.5A2.25 2.25 0 0 1 7.5 5.25h9a2.25 2.25 0 0 1 2.25 2.25v9a2.25 2.25 0 0 1-2.25 2.25h-9a2.25 2.25 0 0 1-2.25-2.25v-9Z"/></svg>
                                    Close Session
                                </button>
                            </form>
                        </div>

                    <?php elseif($session->status === 'closed'): ?>
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <div class="font-bold text-gray-700">Session is closed</div>
                                <div class="text-sm text-gray-500 mt-0.5">Customer carts are locked. Historical records are preserved. You can still record purchases.</div>
                                <?php if($session->snapshot_at): ?>
                                    <div class="mt-1 text-xs text-blue-600">Prices frozen on <?php echo e($session->snapshot_at->format('M j, Y g:i A')); ?></div>
                                <?php endif; ?>
                            </div>
                            <form method="POST" action="<?php echo e(route('admin.sessions.status', $session)); ?>"
                                onsubmit="return confirm('Archive this session? It will be kept permanently for historical records.')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <input type="hidden" name="status" value="archived"/>
                                <button class="inline-flex items-center gap-2 rounded-xl bg-purple-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-purple-500 shadow-sm transition-colors">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                                    Archive Session
                                </button>
                            </form>
                        </div>

                    <?php else: ?>
                        <div class="flex items-center gap-3 text-gray-500">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-purple-100">
                                <svg class="h-5 w-5 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                            </div>
                            <div>
                                <div class="font-bold text-purple-700">Session Archived</div>
                                <div class="text-sm">All cart records, purchase history, and reports remain fully accessible.</div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                
                <div class="lg:col-span-2 space-y-6">
                    
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-4 text-center">
                            <div class="text-2xl font-extrabold text-gray-900"><?php echo e($session->products_count); ?></div>
                            <div class="mt-0.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Products</div>
                        </div>
                        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-4 text-center">
                            <div class="text-2xl font-extrabold text-blue-600"><?php echo e($customersWithItems); ?></div>
                            <div class="mt-0.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">With Cart Items</div>
                        </div>
                        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-4 text-center col-span-2">
                            <div class="text-2xl font-extrabold text-orange-500"><?php echo e($session->session_date->format('M j, Y')); ?></div>
                            <div class="mt-0.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Session Date</div>
                        </div>
                    </div>

                    
                    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                        <h3 class="font-bold text-gray-900 mb-4">Session Details</h3>
                        <dl class="space-y-3 text-sm">
                            <?php if($session->start_datetime): ?>
                                <div class="flex items-center justify-between gap-4 py-2 border-b border-gray-50">
                                    <dt class="text-gray-500 font-medium">Start Time</dt>
                                    <dd class="font-semibold text-gray-800"><?php echo e($session->start_datetime->format('M j, Y g:i A')); ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if($session->end_datetime): ?>
                                <div class="flex items-center justify-between gap-4 py-2 border-b border-gray-50">
                                    <dt class="text-gray-500 font-medium">End Time</dt>
                                    <dd class="font-semibold text-gray-800"><?php echo e($session->end_datetime->format('M j, Y g:i A')); ?></dd>
                                </div>
                            <?php endif; ?>
                            <?php if($session->snapshot_at): ?>
                                <div class="flex items-center justify-between gap-4 py-2 border-b border-gray-50">
                                    <dt class="text-gray-500 font-medium">Prices Frozen At</dt>
                                    <dd class="font-semibold text-blue-600"><?php echo e($session->snapshot_at->format('M j, Y g:i A')); ?></dd>
                                </div>
                            <?php endif; ?>
                            <div class="flex items-center justify-between gap-4 py-2">
                                <dt class="text-gray-500 font-medium">Created</dt>
                                <dd class="font-semibold text-gray-800"><?php echo e($session->created_at->format('M j, Y g:i A')); ?></dd>
                            </div>
                        </dl>

                        <?php if($session->description): ?>
                            <div class="mt-4 rounded-xl bg-gradient-to-br from-blue-50 to-blue-50/30 border border-blue-100 p-4">
                                <div class="text-xs font-bold uppercase tracking-wide text-blue-500 mb-2">Announcement / Description</div>
                                <p class="text-sm text-gray-700 leading-relaxed"><?php echo e($session->description); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <a href="<?php echo e(route('admin.products.index', ['session' => $session->id])); ?>"
                            class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-white shadow-sm p-4 hover:border-blue-200 hover:bg-blue-50/30 transition-all group">
                            <div class="h-10 w-10 rounded-xl bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                                <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-gray-800 group-hover:text-blue-700">Products</div>
                                <div class="text-xs text-gray-400">Manage products</div>
                            </div>
                        </a>
                        <a href="<?php echo e(route('admin.carts.index', ['session' => $session->id])); ?>"
                            class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-white shadow-sm p-4 hover:border-orange-200 hover:bg-orange-50/30 transition-all group">
                            <div class="h-10 w-10 rounded-xl bg-orange-100 flex items-center justify-center group-hover:bg-orange-200 transition-colors">
                                <svg class="h-5 w-5 text-orange-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.429M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-gray-800 group-hover:text-orange-700">Cart Monitoring</div>
                                <div class="text-xs text-gray-400">View all carts</div>
                            </div>
                        </a>
                        <a href="<?php echo e(route('admin.purchases.index', ['session' => $session->id])); ?>"
                            class="flex items-center gap-3 rounded-2xl border border-gray-100 bg-white shadow-sm p-4 hover:border-green-200 hover:bg-green-50/30 transition-all group">
                            <div class="h-10 w-10 rounded-xl bg-green-100 flex items-center justify-center group-hover:bg-green-200 transition-colors">
                                <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-gray-800 group-hover:text-green-700">Purchase Tracking</div>
                                <div class="text-xs text-gray-400">Record purchases</div>
                            </div>
                        </a>
                    </div>
                </div>

                
                <div class="space-y-5">
                    
                    <div class="rounded-2xl border border-red-100 bg-white shadow-sm overflow-hidden">
                        <div class="border-b border-red-100 bg-red-50 px-5 py-3.5">
                            <h3 class="text-xs font-bold uppercase tracking-wide text-red-500">Danger Zone</h3>
                        </div>
                        <div class="px-5 py-5 space-y-4">
                            
                            <?php ($productsWithPhotos = $session->products()->whereNotNull('image')->count()); ?>
                            <?php if($productsWithPhotos > 0): ?>
                                <div class="border border-red-100 rounded-xl p-4 bg-red-50/50">
                                    <div class="flex items-start gap-3">
                                        <svg class="h-5 w-5 mt-0.5 shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                        <div class="flex-1">
                                            <p class="text-xs font-bold text-red-700">Delete All Photos</p>
                                            <p class="text-xs text-gray-600 mt-1">This will remove all <?php echo e($productsWithPhotos); ?> product photo(s) from storage. Product records, carts, and purchase history will remain intact.</p>
                                            <form method="POST" action="<?php echo e(route('admin.sessions.delete-photos', $session)); ?>" class="mt-3"
                                                onsubmit="return confirm('Delete all <?php echo e($productsWithPhotos); ?> photo(s) for this session? This cannot be undone, but product records will remain.')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-red-500 transition-colors">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                                    Delete All Photos
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="flex items-start gap-2.5">
                                    <svg class="h-4 w-4 mt-0.5 shrink-0 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                                    <p class="text-xs text-gray-400">No photos to delete for this session.</p>
                                </div>
                            <?php endif; ?>

                            
                            <?php if($session->status === 'upcoming'): ?>
                                <div class="border-t border-red-100 pt-4">
                                    <p class="text-xs text-gray-500 leading-relaxed">
                                        Upcoming sessions with no customer activity can be permanently deleted along with their products. This cannot be undone.
                                    </p>
                                    <form method="POST" action="<?php echo e(route('admin.sessions.destroy', $session)); ?>"
                                        class="mt-3"
                                        onsubmit="return confirm('Delete this session and all of its products? This cannot be undone.')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="w-full flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-500 transition-colors">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                            Delete Session
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <div class="border-t border-red-100 pt-4">
                                    <div class="flex items-start gap-2.5">
                                        <svg class="h-4 w-4 mt-0.5 shrink-0 text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                                        <p class="text-xs text-gray-500 leading-relaxed">
                                            This session is <span class="font-semibold capitalize"><?php echo e($session->status); ?></span> and protected. Historical records, carts, and purchase data are permanently preserved and cannot be deleted.
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                <div class="flex items-center justify-between border-b border-gray-100 bg-gray-50 px-5 py-3.5">
                    <div>
                        <h3 class="font-bold text-gray-900">Products</h3>
                        <p class="text-xs text-gray-400 mt-0.5"><?php echo e($session->products_count); ?> product<?php echo e($session->products_count === 1 ? '' : 's'); ?> in this session</p>
                    </div>
                    <a href="<?php echo e(route('admin.products.create', ['session' => $session->id])); ?>"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-500 transition-colors">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Add Product
                    </a>
                </div>

                <?php ($products = $session->products()->orderBy('product_name')->get()); ?>

                <?php if($products->isEmpty()): ?>
                    <div class="p-10 text-center">
                        <p class="text-sm font-medium text-gray-500">No products yet.</p>
                        <p class="mt-1 text-xs text-gray-400">Add at least one product before activating this session.</p>
                        <a href="<?php echo e(route('admin.products.create', ['session' => $session->id])); ?>"
                            class="mt-3 inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-500">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            Add First Product
                        </a>
                    </div>
                <?php else: ?>
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead>
                            <tr class="bg-white">
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-gray-400">Product</th>
                                <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-gray-400">Original Price</th>
                                <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-gray-400">Pasabuy Price</th>
                                <th class="px-5 py-3 text-right text-xs font-bold uppercase tracking-wide text-gray-400">Margin</th>
                                <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wide text-gray-400">Status</th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <?php if($product->image): ?>
                                                <img src="<?php echo e(asset('storage/' . $product->image)); ?>" class="h-10 w-10 rounded-xl object-cover ring-1 ring-gray-100 shrink-0" alt="<?php echo e($product->display_name); ?>"/>
                                            <?php else: ?>
                                                <div class="h-10 w-10 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                                                    <svg class="h-5 w-5 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z"/></svg>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="font-semibold text-gray-900"><?php echo e($product->display_name); ?></div>
                                                <?php if($product->description): ?>
                                                    <div class="text-xs text-gray-400 line-clamp-1 max-w-xs"><?php echo e($product->description); ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-mono text-gray-500">
                                        PHP <?php echo e(number_format((float) $product->original_price, 2)); ?>

                                    </td>
                                    <td class="px-5 py-3.5 text-right font-mono font-bold text-orange-600">
                                        PHP <?php echo e(number_format((float) $product->pasabuy_price, 2)); ?>

                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <?php ($margin = (float)$product->pasabuy_price - (float)$product->original_price); ?>
                                        <span class="text-xs font-bold <?php echo e($margin >= 0 ? 'text-green-600' : 'text-red-500'); ?>">
                                            <?php echo e($margin >= 0 ? '+' : ''); ?><?php echo e(number_format($margin, 2)); ?>

                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px] font-bold uppercase
                                            <?php echo e($product->status === 'available' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'); ?>">
                                            <?php echo e($product->status === 'available' ? 'Available' : 'Sold Out'); ?>

                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="<?php echo e(route('admin.products.edit', $product)); ?>"
                                            class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-100 transition-colors">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-50 border-t border-gray-100">
                                <td colspan="6" class="px-5 py-3">
                                    <a href="<?php echo e(route('admin.products.index', ['session' => $session->id])); ?>"
                                        class="text-xs font-semibold text-blue-600 hover:text-blue-800 hover:underline transition-colors">
                                        Manage all products for this session →
                                    </a>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                <?php endif; ?>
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
<?php endif; ?>><?php /**PATH C:\xampp\htdocs\pasabuy\pasabuy-app\resources\views/admin/sessions/show.blade.php ENDPATH**/ ?>