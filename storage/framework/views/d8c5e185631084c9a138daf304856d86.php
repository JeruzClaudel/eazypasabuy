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
            <?php echo e($product->exists ? 'Edit Product' : 'Add Product'); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if($errors->any()): ?>
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data"
                action="<?php echo e($product->exists ? route('admin.products.update', $product) : route('admin.products.store')); ?>"
                class="space-y-5 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <?php echo csrf_field(); ?>
                <?php if($product->exists): ?>
                    <?php echo method_field('PUT'); ?>
                <?php endif; ?>

                <div>
                    <label for="pasabuy_session_id" class="block text-sm font-semibold text-gray-700">Pasabuy Session</label>
                    <select id="pasabuy_session_id" name="pasabuy_session_id" required
                        class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <optgroup label="Active / Open Sessions">
                            <?php $__empty_1 = true; $__currentLoopData = $sessions->whereIn('status', ['active', 'open']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <option value="<?php echo e($s->id); ?>" <?php if(old('pasabuy_session_id', $selectedSessionId) == $s->id): echo 'selected'; endif; ?>>
                                    <?php echo e($s->title); ?> (<?php echo e(ucfirst($s->status)); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <option disabled>No active or open sessions</option>
                            <?php endif; ?>
                        </optgroup>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Only active and open sessions are available. Products cannot be added to closed or archived sessions.</p>
                    <?php $__errorArgs = ['pasabuy_session_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="product_name" class="block text-sm font-semibold text-gray-700">Product Name <span class="text-gray-400">(optional)</span></label>
                    <input id="product_name" name="product_name" type="text" value="<?php echo e(old('product_name', $product->product_name)); ?>"
                        class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="e.g. Korean Ramen" />
                    <p class="mt-1 text-xs text-gray-400">If left blank, the product photo becomes the identifier and it will show as "Unnamed Product".</p>
                    <?php $__errorArgs = ['product_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="3"
                        class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Short description shown to customers"><?php echo e(old('description', $product->description)); ?></textarea>
                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <?php if (isset($component)) { $__componentOriginal2ccf867a578840314a080067e9fb4261 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ccf867a578840314a080067e9fb4261 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.camera-input','data' => ['name' => 'image','label' => 'Product Image','existing' => $product->image]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('camera-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'image','label' => 'Product Image','existing' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->image)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ccf867a578840314a080067e9fb4261)): ?>
<?php $attributes = $__attributesOriginal2ccf867a578840314a080067e9fb4261; ?>
<?php unset($__attributesOriginal2ccf867a578840314a080067e9fb4261); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ccf867a578840314a080067e9fb4261)): ?>
<?php $component = $__componentOriginal2ccf867a578840314a080067e9fb4261; ?>
<?php unset($__componentOriginal2ccf867a578840314a080067e9fb4261); ?>
<?php endif; ?>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="original_price" class="block text-sm font-semibold text-gray-700">Original Price <span class="text-red-500">(admin-only)</span></label>
                        <input id="original_price" name="original_price" type="number" step="0.01" min="0" value="<?php echo e(old('original_price', $product->original_price)); ?>" required
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="45.00" />
                        <?php $__errorArgs = ['original_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="pasabuy_price" class="block text-sm font-semibold text-gray-700">Pasabuy Price <span class="text-orange-500">(customer price)</span></label>
                        <input id="pasabuy_price" name="pasabuy_price" type="number" step="0.01" min="0" value="<?php echo e(old('pasabuy_price', $product->pasabuy_price)); ?>" required
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="65.00" />
                        <?php $__errorArgs = ['pasabuy_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="available_quantity" class="block text-sm font-semibold text-gray-700">Stock Limit <span class="text-gray-400">(optional)</span></label>
                        <input id="available_quantity" name="available_quantity" type="number" min="0" value="<?php echo e(old('available_quantity', $product->available_quantity)); ?>"
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Unlimited" />
                        <?php $__errorArgs = ['available_quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Status</label>
                    <div class="mt-2 flex gap-4">
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="radio" name="status" value="available" <?php if(old('status', $product->status ?? 'available') === 'available'): echo 'checked'; endif; ?> class="text-blue-600" />
                            Available
                        </label>
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="radio" name="status" value="sold_out" <?php if(old('status', $product->status) === 'sold_out'): echo 'checked'; endif; ?> class="text-blue-600" />
                            Sold Out
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="<?php echo e(route('admin.products.index')); ?>" class="rounded-lg px-4 py-2 text-sm font-semibold text-gray-600 hover:text-gray-900">Cancel</a>
                    <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-bold text-white hover:bg-blue-500">
                        <?php echo e($product->exists ? 'Save Changes' : 'Add Product'); ?>

                    </button>
                </div>
            </form>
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
<?php /**PATH C:\xampp\htdocs\pasabuy\pasabuy-app\resources\views/admin/products/form.blade.php ENDPATH**/ ?>