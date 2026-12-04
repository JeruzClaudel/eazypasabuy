<?php ($config = [
    'upcoming' => ['colors' => 'bg-amber-100 text-amber-700', 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
    'active'   => ['colors' => 'bg-green-100 text-green-700', 'icon' => ''],
    'closed'   => ['colors' => 'bg-gray-200 text-gray-600', 'icon' => ''],
    'archived' => ['colors' => 'bg-purple-100 text-purple-700', 'icon' => ''],
]); ?>
<?php ($c = $config[$status] ?? ['colors' => 'bg-gray-100 text-gray-500', 'icon' => '']); ?>
<span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold <?php echo e($c['colors']); ?>">
    <?php if($status === 'active'): ?>
        <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
    <?php endif; ?>
    <?php echo e(ucfirst($status)); ?>

</span>
<?php /**PATH C:\xampp\htdocs\pasabuy\pasabuy-app\resources\views/admin/sessions/partials/status-badge.blade.php ENDPATH**/ ?>