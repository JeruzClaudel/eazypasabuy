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
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Item Requests</h2>
                <p class="mt-0.5 text-sm text-gray-500">Review and approve customer item requests</p>
            </div>
            <div class="text-xs font-semibold text-blue-600 bg-blue-50 rounded-full px-3 py-1">
                <?php echo e($totals['pending']); ?> pending
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            
            <form method="GET" class="flex flex-col sm:flex-row gap-2">
                <select name="session" onchange="this.form.submit()" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>" <?php if($selectedSession?->id === $s->id): echo 'selected'; endif; ?>>
                            <?php echo e($s->title); ?> &mdash; <?php echo e(ucfirst($s->status)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <option value="">All Statuses</option>
                    <option value="pending" <?php if(request('status') === 'pending'): echo 'selected'; endif; ?>>Pending</option>
                    <option value="approved" <?php if(request('status') === 'approved'): echo 'selected'; endif; ?>>Approved</option>
                    <option value="dismissed" <?php if(request('status') === 'dismissed'): echo 'selected'; endif; ?>>Dismissed</option>
                </select>
            </form>

            <?php if(! $selectedSession): ?>
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                    No sessions exist yet.
                </div>
            <?php elseif($requests->isEmpty()): ?>
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                    No requests found.
                </div>
            <?php else: ?>

                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="rounded-2xl border border-yellow-100 bg-yellow-50 shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-yellow-600">Pending Review</div>
                        <div class="mt-2 text-3xl font-extrabold text-yellow-700"><?php echo e($totals['pending']); ?></div>
                    </div>
                    <div class="rounded-2xl border border-green-100 bg-green-50 shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-green-600">Approved</div>
                        <div class="mt-2 text-3xl font-extrabold text-green-700"><?php echo e($totals['approved']); ?></div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-gray-50 shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-gray-600">Dismissed</div>
                        <div class="mt-2 text-3xl font-extrabold text-gray-700"><?php echo e($totals['dismissed']); ?></div>
                    </div>
                </div>

                
                <div class="space-y-4">
                    <?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-4">
                                    
                                    <div class="flex gap-4 flex-1 min-w-0">
                                        <?php if($req->photo): ?>
                                            <div class="h-16 w-16 shrink-0 rounded-lg bg-gray-100 overflow-hidden">
                                                <img src="<?php echo e(asset('storage/' . $req->photo)); ?>" alt="<?php echo e($req->item_name); ?>" class="h-full w-full object-cover"/>
                                            </div>
                                        <?php else: ?>
                                            <div class="h-16 w-16 shrink-0 rounded-lg bg-gray-100 flex items-center justify-center">
                                                <svg class="h-8 w-8 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-6-6 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159M9 11.25h.008v.008H9V11.25zm4 0h.008v.008h-.008V11.25zm4 0h.008v.008h-.008V11.25z"/>
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                        <div class="flex-1 min-w-0">
                                            <div class="font-bold text-gray-900 truncate"><?php echo e($req->item_name); ?></div>
                                            <div class="text-sm text-gray-600 truncate">by <?php echo e($req->user->username); ?> (<?php echo e($req->user->facebook_name); ?>)</div>
                                            <?php if($req->description): ?>
                                                <p class="text-xs text-gray-500 mt-1 line-clamp-2"><?php echo e($req->description); ?></p>
                                            <?php endif; ?>
                                            <div class="mt-2 flex items-center gap-3 text-xs font-semibold text-gray-500">
                                                <span class="rounded-full bg-blue-100 text-blue-700 px-2.5 py-0.5">Qty: <?php echo e($req->quantity); ?></span>
                                                <span><?php echo e($req->created_at->format('M j, Y g:i A')); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="shrink-0 text-right">
                                        <?php if($req->isPending()): ?>
                                            <span class="inline-block rounded-full bg-yellow-100 text-yellow-700 px-3 py-1 text-xs font-bold mb-3">Pending</span>
                                        <?php elseif($req->isApproved()): ?>
                                            <span class="inline-block rounded-full bg-green-100 text-green-700 px-3 py-1 text-xs font-bold mb-3">Approved</span>
                                            <div class="text-xs text-gray-500 mt-1">by <?php echo e($req->reviewer->username); ?></div>
                                        <?php else: ?>
                                            <span class="inline-block rounded-full bg-gray-100 text-gray-700 px-3 py-1 text-xs font-bold mb-3">Dismissed</span>
                                        <?php endif; ?>
                                        <a href="<?php echo e(route('admin.requests.show', $req)); ?>"
                                            class="block mt-3 rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-500 text-center transition-colors">
                                            Review
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\pasabuy\pasabuy-app\resources\views/admin/requests/index.blade.php ENDPATH**/ ?>