<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'My-Edu')); ?></title>

    
    <link rel="icon" href="<?php echo e(asset('images/edulogo.jpg')); ?>">
    <link rel="shortcut icon" href="<?php echo e(asset('images/edulogo.jpg')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/edulogo.jpg')); ?>">

    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans antialiased text-white">
    <div class="min-h-screen bg-gradient-to-br from-indigo-500 via-purple-500 to-blue-500 relative overflow-hidden">
        
        <div class="pointer-events-none fixed inset-0 -z-10">
            <div class="absolute -top-40 -left-40 h-[32rem] w-[32rem] rounded-full bg-cyan-300/30 blur-3xl"></div>
            <div class="absolute top-10 -right-40 h-[34rem] w-[34rem] rounded-full bg-purple-300/30 blur-3xl"></div>
            <div class="absolute -bottom-24 left-1/3 h-[30rem] w-[30rem] rounded-full bg-indigo-300/30 blur-3xl"></div>
        </div>

        <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Page Heading -->
        <?php if(isset($header)): ?>
            <header class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6">
                <div class="rounded-2xl border border-white/30 bg-white/80 backdrop-blur-xl shadow-xl text-slate-900 transition duration-300">
                    <div class="px-6 py-5">
                        <?php echo e($header); ?>

                    </div>
                </div>
            </header>
        <?php endif; ?>

        <!-- Page Content -->
        <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6">
            <div class="rounded-2xl border border-white/30 bg-white/80 backdrop-blur-xl shadow-xl text-slate-900 p-4 sm:p-6 transition duration-300">
                <?php echo e($slot); ?>

            </div>
        </main>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\layouts\app.blade.php ENDPATH**/ ?>