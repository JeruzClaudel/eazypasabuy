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
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Cart Monitoring</h2>
                <p class="mt-0.5 text-sm text-gray-500">Live view of all customer carts</p>
            </div>
            
            <div x-data="{ statusText: 'Ready' }" @store-updated.window="statusText = $event.detail.statusText"
                class="text-xs font-semibold text-gray-400" x-text="statusText"></div>
        </div>
     <?php $__env->endSlot(); ?>

    
    
    
    <div
        x-data="cartMonitor({
            pollUrl:   '<?php echo e(route('admin.carts.poll')); ?>',
            sessionId: <?php echo e($selectedSession?->id ?? 'null'); ?>,
            interval:  30,
        })"
        x-init="init()"
        class="py-8"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            
            <form method="GET" class="flex flex-col sm:flex-row gap-2">
                <select name="session" onchange="this.form.submit()" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>" <?php if($selectedSession?->id === $s->id): echo 'selected'; endif; ?>>
                            <?php echo e($s->title); ?> &mdash; <?php echo e(ucfirst($s->status)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Search username or Facebook name..."
                    class="flex-1 rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm" />
                <button class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-bold text-white hover:bg-gray-700">Search</button>
            </form>

            <?php if(! $selectedSession): ?>
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                    No sessions exist yet.
                </div>
            <?php else: ?>

                
                <div class="flex items-center justify-between rounded-2xl border border-gray-100 bg-white px-5 py-3 shadow-sm">
                    <div class="flex items-center gap-2">
                        <span :class="polling ? 'bg-green-500 animate-pulse' : 'bg-gray-300'" class="inline-block h-2 w-2 rounded-full"></span>
                        <span class="text-xs font-semibold text-gray-500" x-text="polling ? 'Live — updating every 30 s' : 'Paused'"></span>
                        <span class="text-xs text-gray-400" x-show="lastUpdated" x-text="'· Last updated ' + lastUpdated"></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button @click="refresh()" type="button"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-bold text-gray-700 hover:bg-gray-200 transition-colors">
                            <svg class="h-3.5 w-3.5" :class="loading ? 'animate-spin' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
                            </svg>
                            Refresh now
                        </button>
                        <button @click="polling = !polling" type="button"
                            :class="polling ? 'text-red-600 hover:bg-red-50' : 'text-green-600 hover:bg-green-50'"
                            class="rounded-lg px-3 py-1.5 text-xs font-bold transition-colors">
                            <span x-text="polling ? 'Pause' : 'Resume'"></span>
                        </button>
                    </div>
                </div>

                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-gray-400">Customers with Carts</div>
                        <div class="mt-2 text-3xl font-extrabold text-gray-900" x-text="totals.customers ?? '<?php echo e($totals['customers']); ?>'"></div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-gray-400">Total Requested Items</div>
                        <div class="mt-2 text-3xl font-extrabold text-gray-900" x-text="totals.items ?? '<?php echo e($totals['items']); ?>'"></div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-blue-50 shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-blue-500">Est. EaZy Pasabuy Sales</div>
                        <div class="mt-2 text-2xl font-extrabold text-blue-700"
                            x-text="'PHP ' + (totals.sales !== undefined ? formatMoney(totals.sales) : '<?php echo e(number_format($totals['sales'], 2)); ?>')"></div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-green-50 shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-green-600">Est. Gross Profit</div>
                        <div class="mt-2 text-2xl font-extrabold text-green-700"
                            x-text="'PHP ' + (totals.profit !== undefined ? formatMoney(totals.profit) : '<?php echo e(number_format($totals['profit'], 2)); ?>')"></div>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                    
                    <div class="xl:col-span-2 space-y-4">
                        <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wide">
                            Customer Carts
                            <?php if($search): ?>
                                <span class="ms-2 text-xs font-normal text-gray-400 normal-case">Filtered by &ldquo;<?php echo e($search); ?>&rdquo;</span>
                            <?php endif; ?>
                        </h3>

                        
                        <div x-show="customers.length === 0" class="rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center text-sm text-gray-500">
                            <?php if($search): ?>
                                No customers found matching &ldquo;<?php echo e($search); ?>&rdquo;.
                            <?php else: ?>
                                No customers have added items to their carts yet.
                            <?php endif; ?>
                        </div>

                        
                        <template x-for="customer in customers" :key="customer.id">
                            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                                
                                <div class="px-5 py-4 flex items-center justify-between bg-gray-50 border-b border-gray-100">
                                    <div>
                                        <div class="font-bold text-gray-900" x-text="customer.username"></div>
                                        <div class="text-sm text-gray-500" x-text="customer.facebook_name"></div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="text-right">
                                            <div class="text-xs text-gray-400">Cart Total</div>
                                            <div class="font-extrabold text-orange-600" x-text="'PHP ' + formatMoney(customer.cart_total)"></div>
                                        </div>
                                        <a :href="'<?php echo e(url('admin/cart-monitoring')); ?>/' + customer.id + '?session=<?php echo e($selectedSession->id); ?>'"
                                            class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-500 whitespace-nowrap">
                                            View Cart
                                        </a>
                                    </div>
                                </div>

                                
                                <ul class="divide-y divide-gray-50">
                                    <template x-for="item in customer.items" :key="item.product_id">
                                        <li class="px-5 py-3 flex items-center gap-3 text-sm">
                                            <div class="h-10 w-10 shrink-0 rounded-lg bg-gray-100 overflow-hidden">
                                                <template x-if="item.image">
                                                    <img :src="item.image" :alt="item.product_name" class="h-full w-full object-cover" loading="lazy"/>
                                                </template>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <span class="font-semibold text-gray-800" x-text="item.product_name"></span>
                                                <span class="text-gray-400 mx-1">&times;</span>
                                                <span class="font-bold text-gray-700" x-text="item.quantity"></span>
                                            </div>
                                            <div class="text-right whitespace-nowrap">
                                                <div class="text-xs text-gray-400" x-text="'PHP ' + formatMoney(item.pasabuy_price) + ' each'"></div>
                                                <div class="font-bold text-gray-800" x-text="'PHP ' + formatMoney(item.subtotal)"></div>
                                            </div>
                                        </li>
                                    </template>
                                </ul>
                                <div class="px-5 py-2 text-right text-xs text-gray-400 border-t border-gray-50"
                                    x-text="customer.last_updated ? 'Last updated: ' + customer.last_updated : ''"></div>
                            </div>
                        </template>
                    </div>

                    
                    <div class="space-y-4">
                        <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wide">Consolidated Shopping List</h3>
                        <p class="text-xs text-gray-400">Total requested quantities across all carts &mdash; your buying guide.</p>

                        <div x-show="consolidated.length === 0" class="rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center text-sm text-gray-400">
                            No cart items yet.
                        </div>

                        <div x-show="consolidated.length > 0" class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-100 text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Product</th>
                                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Qty</th>
                                        <th class="px-4 py-3 text-right font-semibold text-gray-600">Est. Sales</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    <template x-for="row in consolidated" :key="row.id">
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <template x-if="row.image">
                                                        <img :src="row.image" :alt="row.product_name" class="h-8 w-8 rounded object-cover shrink-0" loading="lazy"/>
                                                    </template>
                                                    <span class="font-semibold text-gray-800" x-text="row.product_name"></span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-right">
                                                <span class="rounded-full bg-blue-100 text-blue-700 px-2.5 py-1 text-xs font-bold" x-text="row.total_qty"></span>
                                            </td>
                                            <td class="px-4 py-3 text-right font-semibold text-orange-600" x-text="'PHP ' + formatMoney(row.total_sales)"></td>
                                        </tr>
                                    </template>
                                </tbody>
                                <tfoot class="bg-gray-50 border-t border-gray-200">
                                    <tr>
                                        <td class="px-4 py-3 font-bold text-gray-700">Total</td>
                                        <td class="px-4 py-3 text-right font-bold text-gray-700" x-text="consolidated.reduce((s,r)=>s+r.total_qty,0)"></td>
                                        <td class="px-4 py-3 text-right font-bold text-orange-700" x-text="'PHP ' + formatMoney(totals.sales || 0)"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        
                        <div x-show="consolidated.length > 0" class="rounded-2xl border border-blue-100 bg-blue-50 p-4">
                            <h4 class="text-xs font-bold uppercase text-blue-700 mb-2">Shopping Guide</h4>
                            <ul class="space-y-1">
                                <template x-for="row in consolidated" :key="row.id">
                                    <li class="flex items-center justify-between text-sm text-blue-900">
                                        <span x-text="row.product_name"></span>
                                        <span class="font-extrabold" x-text="row.total_qty + ' pcs'"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    
    
    <script>
    function cartMonitor({ pollUrl, sessionId, interval = 15 }) {
        return {
            customers:    <?php echo json_encode($customersJson, 15, 512) ?>,
            consolidated: <?php echo json_encode($consolidatedJson, 15, 512) ?>,
            totals:       <?php echo json_encode($totals, 15, 512) ?>,
            polling:      true,
            loading:      false,
            lastUpdated:  null,
            timer:        null,

            init() {
                // Initialize store status
                window.dispatchEvent(new CustomEvent('store-updated', {
                    detail: { statusText: 'Initializing...' }
                }));
                this.scheduleNext();
            },

            scheduleNext() {
                clearTimeout(this.timer);
                if (this.polling) {
                    this.timer = setTimeout(() => this.refresh(), interval * 1000);
                }
            },

            async refresh() {
                if (this.loading) return;
                this.loading = true;
                try {
                    const url = sessionId
                        ? `${pollUrl}?session=${sessionId}`
                        : pollUrl;
                    const res  = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                    });
                    if (! res.ok) throw new Error('HTTP ' + res.status);
                    const data = await res.json();
                    
                    // Only update if data actually changed to avoid unnecessary re-renders
                    if (JSON.stringify(this.customers) !== JSON.stringify(data.customers)) {
                        this.customers = data.customers;
                    }
                    if (JSON.stringify(this.consolidated) !== JSON.stringify(data.consolidated)) {
                        this.consolidated = data.consolidated;
                    }
                    if (JSON.stringify(this.totals) !== JSON.stringify(data.totals)) {
                        this.totals = data.totals;
                    }
                    
                    this.lastUpdated  = data.last_updated;
                    // Dispatch event for status update
                    window.dispatchEvent(new CustomEvent('store-updated', {
                        detail: { statusText: `✓ Updated ${new Date().toLocaleTimeString()}` }
                    }));
                } catch (e) {
                    console.warn('[CartMonitor] poll failed:', e.message);
                    // Dispatch error status
                    window.dispatchEvent(new CustomEvent('store-updated', {
                        detail: { statusText: `✗ Error: ${e.message}` }
                    }));
                } finally {
                    this.loading = false;
                    if (this.polling) this.scheduleNext();
                }
            },

            formatMoney(value) {
                return Number(value).toLocaleString('en-PH', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });
            },
        };
    }
    </script>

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
<?php /**PATH C:\xampp\htdocs\pasabuy\pasabuy-app\resources\views/admin/carts/index.blade.php ENDPATH**/ ?>