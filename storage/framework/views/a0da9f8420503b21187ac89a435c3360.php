<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo e($title ?? 'Relevé'); ?> — <?php echo e($month ?? ''); ?></title>
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
  <style>
    @media print {
      .no-print { display:none !important; }
      body { background:#fff !important; }
      .print-shadow-none { box-shadow:none !important; }
      .print-border { border:1px solid #e2e8f0 !important; }
      .print-p-0 { padding:0 !important; }
    }
  </style>
</head>

<body class="bg-slate-50 text-slate-900">
  <?php
    $month = $month ?? now()->format('Y-m');
    $title = $title ?? 'Relevé';
    $total = (float)($total ?? 0);
    $count = isset($payments) ? $payments->count() : 0;

    $type = $type ?? request('type', '');
    $id = $id ?? (int)request('id', 0);
  ?>

  <div class="max-w-4xl mx-auto p-8 print-p-0">
    
    <div class="flex items-start justify-between gap-6">
      <div>
        <div class="text-2xl font-semibold">Groupe Scolaire Achbal Ryad</div>
        <div class="text-sm text-slate-500">Relevé — <?php echo e($month); ?></div>

        <div class="mt-2 text-sm text-slate-700">
          <span class="font-semibold"><?php echo e($title); ?></span>
          <?php if($type && $id): ?>
            <span class="text-slate-500"> (<?php echo e($type); ?> #<?php echo e($id); ?>)</span>
          <?php endif; ?>
        </div>
      </div>

      <div class="no-print flex items-center gap-3">
        <button onclick="window.print()"
          class="rounded-xl bg-black text-white px-4 py-2 text-sm font-semibold">
          Imprimer
        </button>
      </div>
    </div>

    
    <div class="mt-6 rounded-2xl bg-white border border-slate-200 p-6 print-border print-shadow-none">
      
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
          <div class="text-xs text-slate-500">Total</div>
          <div class="mt-1 text-lg font-semibold text-slate-900"><?php echo e(number_format($total, 2)); ?> MAD</div>
        </div>

        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
          <div class="text-xs text-slate-500">Opérations</div>
          <div class="mt-1 text-lg font-semibold text-slate-900"><?php echo e($count); ?></div>
        </div>

        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
          <div class="text-xs text-slate-500">Période</div>
          <div class="mt-1 text-lg font-semibold text-slate-900"><?php echo e($month); ?></div>
        </div>
      </div>

      
      <div class="mt-6 overflow-hidden rounded-xl border border-slate-200">
        <table class="min-w-full text-sm">
          <thead class="bg-slate-50">
            <tr class="text-left text-slate-700">
              <th class="p-3">Date</th>
              <th class="p-3">Période</th>
              <th class="p-3">Parent</th>
              <th class="p-3">Élève</th>
              <th class="p-3">Méthode</th>
              <th class="p-3 text-right">Montant</th>
              <th class="p-3">Reçu</th>
            </tr>
          </thead>

          <tbody class="text-slate-800">
            <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr class="border-t">
                <td class="p-3 whitespace-nowrap">
                  <?php echo e($p->paid_at?->format('Y-m-d H:i') ?? '—'); ?>

                </td>

                <td class="p-3 whitespace-nowrap">
                  <?php echo e($p->period_month?->format('Y-m') ?? '—'); ?>

                </td>

                <td class="p-3">
                  <?php echo e($p->student?->parentUser?->name ?? '—'); ?>

                </td>

                <td class="p-3 font-semibold">
                  <?php echo e($p->student?->full_name ?? '—'); ?>

                </td>

                <td class="p-3 uppercase text-xs font-semibold text-slate-600">
                  <?php echo e($p->method ?? '—'); ?>

                </td>

                <td class="p-3 text-right font-semibold">
                  <?php echo e(number_format((float)($p->amount ?? 0), 2)); ?> MAD
                </td>

                <td class="p-3">
                  <?php if($p->receipt): ?>
                    <?php echo e($p->receipt->receipt_number ?? '—'); ?>

                  <?php else: ?>
                    —
                  <?php endif; ?>
                </td>
              </tr>

              <?php if(!empty($p->note)): ?>
                <tr class="border-t bg-slate-50/50">
                  <td class="p-3 text-xs text-slate-500" colspan="7">
                    Note: <span class="text-slate-700 font-semibold"><?php echo e($p->note); ?></span>
                  </td>
                </tr>
              <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr>
                <td colspan="7" class="p-6 text-slate-500">Aucune opération.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      
      <div class="mt-6 text-xs text-slate-500 flex items-center justify-between">
        <div>Généré le: <?php echo e(now()->format('Y-m-d H:i')); ?></div>
        <div>© <?php echo e(date('Y')); ?> Achbal Ryad</div>
      </div>
    </div>
  </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\admin\finance\print-statement.blade.php ENDPATH**/ ?>