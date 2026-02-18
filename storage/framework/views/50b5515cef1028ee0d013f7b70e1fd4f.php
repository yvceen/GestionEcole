<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_','-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Edu</title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        @keyframes floaty { 0%,100%{ transform: translateY(0);} 50%{ transform: translateY(-8px);} }
        .floaty { animation: floaty 7s ease-in-out infinite; }
    </style>
    <link rel="icon" href="<?php echo e(asset('images/edulogo.jpg')); ?>?v=3">
    <link rel="shortcut icon" href="<?php echo e(asset('images/edulogo.jpg')); ?>?v=3">
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/edulogo.jpg')); ?>?v=3">
</head>
<body class="min-h-screen bg-[#F6F7FB] text-slate-900">

<div class="pointer-events-none fixed inset-0 -z-10">
    <div class="absolute -top-28 -left-28 h-[34rem] w-[34rem] rounded-full bg-white/70 blur-3xl"></div>
    <div class="absolute top-24 -right-28 h-[34rem] w-[34rem] rounded-full bg-white/60 blur-3xl"></div>
    <div class="absolute bottom-0 left-1/4 h-[34rem] w-[34rem] rounded-full bg-white/50 blur-3xl"></div>
</div>

<div class="min-h-screen grid place-items-center px-4 py-10">
    <div class="w-full max-w-md">

        <div class="mb-6 flex items-center justify-between">
            <a href="<?php echo e(url('/')); ?>" class="flex items-center gap-3">
                <div class="h-12 w-12 rounded-full overflow-hidden shadow">
                    <img src="<?php echo e(asset('images/edulogo.jpg')); ?>" alt="My Edu" class="h-full w-full object-cover object-center">
                </div>
                <div class="leading-tight">
                    <div class="text-sm font-semibold"><?php echo e(config('app.name', 'My-Edu')); ?></div>
                    <div class="text-xs text-slate-500">Connexion sécurisée</div>
                </div>
            </a>
            <a href="<?php echo e(url('/')); ?>" class="text-sm font-semibold text-slate-700 hover:underline">Retour</a>
        </div>

        <div class="floaty rounded-[32px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_28px_70px_-50px_rgba(0,0,0,.55)]">
            <?php echo e($slot); ?>

        </div>

        <div class="mt-6 text-center text-xs text-slate-500">
            Besoin d’aide ? <span class="font-semibold text-slate-700">yassine@myedu.school</span>
        </div>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views/layouts/guest.blade.php ENDPATH**/ ?>