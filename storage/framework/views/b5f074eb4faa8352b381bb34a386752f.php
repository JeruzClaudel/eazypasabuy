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
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Products</h2>
            <a href="<?php echo e(route('admin.products.create', ['session' => request('session')])); ?>" class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white hover:bg-blue-500">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Add Product
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <?php if(session('success')): ?>
                <div class="rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm font-medium text-green-700"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <!-- Filters -->
            <form method="GET" class="flex flex-col sm:flex-row gap-2">
                <select name="session" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <option value="">All sessions</option>
                    <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>" <?php if(request('session') == $s->id): echo 'selected'; endif; ?>><?php echo e($s->title); ?> (<?php echo e(ucfirst($s->status)); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search product name..."
                    class="flex-1 rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm" />
                <select name="status" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <option value="">All statuses</option>
                    <option value="available" <?php if(request('status') === 'available'): echo 'selected'; endif; ?>>Available</option>
                    <option value="sold_out" <?php if(request('status') === 'sold_out'): echo 'selected'; endif; ?>>Sold Out</option>
                </select>
                <button class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-bold text-white hover:bg-gray-700">Filter</button>
            </form>

            <?php if($selectedSession): ?>
                <div class="rounded-xl bg-blue-50 border border-blue-200 px-4 py-3 text-sm text-blue-800">
                    Showing products for <span class="font-bold"><?php echo e($selectedSession->title); ?></span>
                    &middot; <a class="underline font-semibold" href="<?php echo e(route('admin.sessions.show', $selectedSession)); ?>">Back to session</a>
                </div>
            <?php endif; ?>

            <?php if($products->isEmpty()): ?>
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                    No products found. Add your first product to a session.
                </div>
            <?php else: ?>
                <div class="overflow-x-auto rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Product</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Session</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600">Original</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600">Pasabuy</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600">Diff/Item</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Stock</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <?php if($product->image): ?>
                                                <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->display_name); ?>" class="h-10 w-10 rounded-lg object-cover" />
                                            <?php else: ?>
                                                <div class="h-10 w-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-300">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z" /></svg>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="font-semibold text-gray-900"><?php echo e($product->display_name); ?></div>
                                                <div class="text-xs text-gray-400 line-clamp-1"><?php echo e(Str::limit($product->description, 40)); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600"><?php echo e($product->pasabuySession->title); ?></td>
                                    <td class="px-4 py-3 text-right font-mono text-gray-600"><?php echo e(number_format((float) $product->original_price, 2)); ?></td>
                                    <td class="px-4 py-3 text-right font-mono font-bold text-orange-600"><?php echo e(number_format((float) $product->pasabuy_price, 2)); ?></td>
                                    <td class="px-4 py-3 text-right font-mono text-green-600">+<?php echo e(number_format((float) $product->pasabuy_price - (float) $product->original_price, 2)); ?></td>
                                    <td class="px-4 py-3 text-gray-600"><?php echo e($product->available_quantity === null ? 'Unlimited' : $product->available_quantity); ?></td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold uppercase <?php echo e($product->status === 'available' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'); ?>">
                                            <?php echo e($product->status === 'available' ? 'Available' : 'Sold Out'); ?>

                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <form method="POST" action="<?php echo e(route('admin.products.toggle-status', $product)); ?>" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button class="rounded-lg bg-gray-100 px-2.5 py-1.5 text-xs font-bold text-gray-700 hover:bg-gray-200" title="Toggle availability">
                                                <?php echo e($product->status === 'available' ? 'Mark Sold Out' : 'Mark Available'); ?>

                                            </button>
                                        </form>
                                        <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="rounded-lg bg-blue-50 px-2.5 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-100">Edit</a>
                                        <form method="POST" action="<?php echo e(route('admin.products.destroy', $product)); ?>" class="inline" onsubmit="return confirm('Delete this product?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button class="rounded-lg bg-red-50 px-2.5 py-1.5 text-xs font-bold text-red-600 hover:bg-red-100">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4"><?php echo e($products->links()); ?></div>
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
<?php /**PATH C:\xampp\htdocs\pasabuy\pasabuy-app\resources\views/admin/products/index.blade.php ENDPATH**/ ?>