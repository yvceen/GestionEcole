<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Transport Management Dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Transport Management Dashboard']); ?>
    <div class="max-w-6xl mx-auto">
        <div class="mb-6">
            <div class="text-3xl font-semibold text-slate-900">Transport Management Dashboard</div>
            <div class="mt-1 text-slate-600">Manage vehicles, routes, and assignments for school ID: <?php echo e($schoolId); ?>.</div>
        </div>

        
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
            <div class="flex items-start gap-3">
                <div class="text-2xl">📋</div>
                <div>
                    <div class="font-semibold text-emerald-900">Summary</div>
                    <div class="mt-1 text-sm text-emerald-800">
                        Vehicles: <?php echo e($vehiclesCount); ?> | Routes: <?php echo e($routesCount); ?> | Assignments: <?php echo e($assignmentsCount); ?>

                    </div>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="<?php echo e(route('admin.transport.vehicles.index')); ?>" class="block rounded-2xl border border-slate-200 bg-white p-6 hover:shadow">
                <div class="text-3xl mb-2">🚌</div>
                <div class="font-semibold text-slate-900 mb-1">Vehicles</div>
                <div class="text-sm text-slate-600 mb-4">Manage vehicles, chauffeurs, and assignments.</div>
            </a>

            <a href="<?php echo e(route('admin.transport.routes.index')); ?>" class="block rounded-2xl border border-slate-200 bg-white p-6 hover:shadow">
                <div class="text-3xl mb-2">🛣️</div>
                <div class="font-semibold text-slate-900 mb-1">Routes</div>
                <div class="text-sm text-slate-600 mb-4">Manage transport routes and itineraries.</div>
            </a>

            <a href="<?php echo e(route('admin.transport.assignments.index')); ?>" class="block rounded-2xl border border-slate-200 bg-white p-6 hover:shadow">
                <div class="text-3xl mb-2">👥</div>
                <div class="font-semibold text-slate-900 mb-1">Assignments</div>
                <div class="text-sm text-slate-600 mb-4">Assign students to transport routes.</div>
            </a>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 opacity-60">
                <div class="text-3xl mb-2">📍</div>
                <div class="font-semibold text-slate-900 mb-1">Tracking</div>
                <div class="text-sm text-slate-600 mb-4">Real-time bus tracking (coming soon).</div>
                <button disabled class="w-full rounded-xl bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 cursor-not-allowed">
                    Coming soon
                </button>
            </div>
        </div>

        
        <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6">
            <div class="mb-4">
                <div class="font-semibold text-slate-900">Transport Costs</div>
                <div class="text-sm text-slate-600">Monthly transport fees are configured per student in the fee plans.</div>
            </div>

            <div class="rounded-xl bg-slate-50 p-4 text-sm text-slate-700">
                <strong>Note:</strong> Monthly transport amounts for each student are defined in the
                <a href="<?php echo e(route('admin.students.index')); ?>" class="font-semibold text-slate-900 underline hover:text-slate-700">
                    Students → Fees
                </a>
                section of the administration.
            </div>
        </div>

        
        <div class="mt-8 rounded-2xl border border-slate-200 bg-slate-50 p-6">
            <div class="font-semibold text-slate-900 mb-3">In Development 🚀</div>
            <p class="text-sm text-slate-700 leading-relaxed">
                This module will enable full school transport management including:
            </p>
            <ul class="mt-3 space-y-2 text-sm text-slate-700">
                <li>✓ Creation and management of transport circuits</li>
                <li>✓ Configuration of stops with GPS addresses</li>
                <li>✓ Automatic assignment of students to circuits</li>
                <li>✓ Real-time bus tracking</li>
                <li>✓ Parent notifications in case of delays</li>
                <li>✓ Usage and cost reports</li>
            </ul>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/admin/transport/index.blade.php ENDPATH**/ ?>