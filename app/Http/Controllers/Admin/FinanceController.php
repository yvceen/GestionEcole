<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\Student;
use App\Models\User;
use App\Models\ParentStudentFee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $month = $request->get('month') ?: now()->format('Y-m');
        $monthDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();

        $q = trim((string) $request->get('q', ''));

        $monthStart = $monthDate->copy()->startOfMonth();
        $monthEnd   = $monthDate->copy()->endOfMonth();

        // ✅ Revenue of the month (scoped)
        $thisMonthRevenue = Payment::query()
            ->where('school_id', $schoolId)
            ->whereBetween('paid_at', [$monthStart, $monthEnd])
            ->sum('amount');

        // ✅ Recent payments (scoped)
        $recentPayments = Payment::query()
            ->where('school_id', $schoolId)
            ->with(['student.parentUser', 'receipt'])
            ->whereBetween('paid_at', [$monthStart, $monthEnd])
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->whereHas('student', fn($s) => $s->where('full_name', 'like', "%{$q}%"))
                      ->orWhereHas('student.parentUser', function ($p) use ($q) {
                          $p->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%")
                            ->orWhere('phone', 'like', "%{$q}%");
                      });
                });
            })
            ->orderByDesc('paid_at')
            ->paginate(10)
            ->withQueryString();

        // =========================
        // ✅ Unpaid + Arrears + Chart (12 months)
        // =========================
        $students = Student::query()
            ->where('school_id', $schoolId)
            ->with(['parentUser','classroom','feePlan'])
            ->whereHas('feePlan')
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('full_name', 'like', "%{$q}%")
                      ->orWhereHas('parentUser', function ($p) use ($q) {
                          $p->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%")
                            ->orWhere('phone', 'like', "%{$q}%");
                      });
                });
            })
            ->get();

        $from12 = $monthDate->copy()->subMonths(11)->startOfMonth();
        $to12   = $monthDate->copy()->endOfMonth();

        // ✅ payments in last 12 months (scoped)
        $payments12 = Payment::query()
            ->where('school_id', $schoolId)
            ->whereBetween('period_month', [$from12->toDateString(), $to12->toDateString()])
            ->get(['student_id','period_month']);

        $paidMap = [];
        foreach ($payments12 as $p) {
            if (!$p->period_month) continue;
            $ym = Carbon::parse($p->period_month)->format('Y-m');
            $paidMap[$p->student_id][$ym] = true;
        }

        $unpaidThisMonth = [];
        $arrears = [];

        foreach ($students as $s) {
            $fp = $s->feePlan;
            if (!$fp) continue;

            $monthlyTotal = (float)(
                ($fp->tuition_monthly ?? 0) +
                ($fp->canteen_monthly ?? 0) +
                ($fp->transport_monthly ?? 0)
            );
            if ($monthlyTotal <= 0) continue;

            $ymNow = $monthDate->format('Y-m');

            $startMonth = (int)($fp->starts_month ?? 9);
            $schoolYearStart = Carbon::create($monthDate->year, $startMonth, 1);
            if ($monthDate->month < $startMonth) {
                $schoolYearStart = Carbon::create($monthDate->year - 1, $startMonth, 1);
            }

            $missing = [];
            $cursor = $schoolYearStart->copy();
            while ($cursor->lte($monthDate)) {
                $ym = $cursor->format('Y-m');
                $isPaid = !empty($paidMap[$s->id][$ym]);
                if (!$isPaid) $missing[] = $ym;
                $cursor->addMonth();
            }

            if (in_array($ymNow, $missing, true)) {
                $unpaidThisMonth[] = [
                    'student_id' => $s->id,
                    'student' => $s->full_name,
                    'parent' => $s->parentUser?->name ?? '-',
                    'classroom' => $s->classroom?->name ?? '-',
                    'monthly_total' => $monthlyTotal,
                ];
            }

            $arrearsMonths = array_values(array_filter($missing, fn($x) => $x !== $ymNow));
            if (count($arrearsMonths)) {
                $arrears[] = [
                    'student_id' => $s->id,
                    'student' => $s->full_name,
                    'parent' => $s->parentUser?->name ?? '-',
                    'classroom' => $s->classroom?->name ?? '-',
                    'missing_months' => $arrearsMonths,
                    'missing_count' => count($arrearsMonths),
                    'monthly_total' => $monthlyTotal,
                ];
            }
        }

        // ✅ chart unpaid last 12 months
        $unpaidByMonth = [];
        $cursor = $from12->copy();
        while ($cursor->lte($monthDate)) {
            $ym = $cursor->format('Y-m');
            $count = 0;

            foreach ($students as $s) {
                $fp = $s->feePlan;
                if (!$fp) continue;

                $startMonth = (int)($fp->starts_month ?? 9);
                $schoolYearStart = Carbon::create($cursor->year, $startMonth, 1);
                if ($cursor->month < $startMonth) {
                    $schoolYearStart = Carbon::create($cursor->year - 1, $startMonth, 1);
                }
                if ($cursor->lt($schoolYearStart)) continue;

                if (empty($paidMap[$s->id][$ym])) $count++;
            }

            $unpaidByMonth[] = [
                'ym' => $ym,
                'label' => $cursor->format('M y'),
                'count' => $count,
            ];

            $cursor->addMonth();
        }

        return view('admin.finance.index', compact(
            'month',
            'thisMonthRevenue',
            'recentPayments',
            'unpaidThisMonth',
            'arrears',
            'unpaidByMonth',
            'q'
        ));
    }

    public function createPayment()
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        // ✅ Parents scoped by school
        $parents = User::query()
            ->where('school_id', $schoolId)
            ->where('role', 'parent')
            ->orderBy('name')
            ->get(['id','name','email']);

        return view('admin.finance.create-payment', compact('parents'));
    }

    public function storePayment(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $data = $request->validate([
            'parent_id'     => ['required','exists:users,id'],
            'student_ids'   => ['required','array','min:1'],
            'student_ids.*' => ['required','exists:students,id'],
            'months'        => ['required','array','min:1'],
            'months.*'      => ['required','date_format:Y-m'],
            'method'        => ['required','in:cash,transfer,card,check'],
            'paid_at'       => ['nullable','date'],
            'note'          => ['nullable','string','max:255'],
        ]);

        // ✅ Parent must be in same school
        $parentOk = User::query()
            ->where('id', $data['parent_id'])
            ->where('school_id', $schoolId)
            ->where('role', 'parent')
            ->exists();

        if (!$parentOk) {
            return back()->withErrors(['parent_id' => "Parent invalide pour cette école."])->withInput();
        }

        // ✅ Students must be in same school AND same parent
        $countOk = Student::query()
            ->where('school_id', $schoolId)
            ->whereIn('id', $data['student_ids'])
            ->where('parent_user_id', $data['parent_id'])
            ->count();

        if ($countOk !== count($data['student_ids'])) {
            return back()
                ->withErrors(['student_ids' => "Un ou plusieurs élèves ne correspondent pas à ce parent / école."])
                ->withInput();
        }

        $paidAt = !empty($data['paid_at']) ? Carbon::parse($data['paid_at']) : now();

        try {
            $result = DB::transaction(function () use ($data, $paidAt, $schoolId) {
                $year = $paidAt->format('Y');

                // ✅ receipt seq per school + year (safe)
                $last = Receipt::query()
                    ->where('school_id', $schoolId)
                    ->whereYear('issued_at', $year)
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                $nextSeq = 1;
                if ($last && $last->receipt_number) {
                    $parts = explode('-', (string)$last->receipt_number);
                    $maybe = end($parts);
                    if (is_numeric($maybe)) $nextSeq = ((int)$maybe) + 1;
                }

                $receiptNumber = sprintf('R-%s-%06d', $year, $nextSeq);

                $receipt = Receipt::create([
                    'school_id'     => $schoolId,
                    'receipt_number'=> $receiptNumber,
                    'parent_id'     => $data['parent_id'],
                    'method'        => $data['method'],
                    'total_amount'  => 0,
                    'issued_at'     => $paidAt,
                    'received_by_admin_user_id' => auth()->id(),
                    'note'          => $data['note'] ?? null,
                ]);

                $created = 0;
                $skipped = [];
                $total   = 0;

                foreach ($data['student_ids'] as $studentId) {
                    $student = Student::query()
                        ->where('school_id', $schoolId)
                        ->with('feePlan')
                        ->findOrFail($studentId);

                    $fp = $student->feePlan;
                    if (!$fp) continue;

                    $monthlyAmount = (float)(
                        ($fp->tuition_monthly ?? 0) +
                        ($fp->canteen_monthly ?? 0) +
                        ($fp->transport_monthly ?? 0)
                    );
                    if ($monthlyAmount <= 0) continue;

                    foreach ($data['months'] as $ym) {
                        $periodMonth = Carbon::createFromFormat('Y-m', $ym)->startOfMonth()->toDateString();

                        // ✅ prevent duplicates (scoped)
                        $exists = Payment::query()
                            ->where('school_id', $schoolId)
                            ->where('student_id', $student->id)
                            ->whereDate('period_month', $periodMonth)
                            ->exists();

                        if ($exists) {
                            $skipped[] = $student->full_name . " ({$ym})";
                            continue;
                        }

                        $payment = Payment::create([
                            'school_id'   => $schoolId,
                            'receipt_id'  => $receipt->id,
                            'student_id'  => $student->id,
                            'amount'      => $monthlyAmount,
                            'method'      => $data['method'],
                            'period_month'=> $periodMonth,
                            'paid_at'     => $paidAt,
                            'received_by_admin_user_id' => auth()->id(),
                            'note'        => $data['note'] ?? null,
                        ]);

                        $created++;
                        $total += (float) $payment->amount;
                    }
                }

                if ($created === 0) {
                    throw new \Exception("Aucun paiement créé (déjà payés ou frais = 0).");
                }

                $receipt->update(['total_amount' => $total]);

                return [
                    'receipt_id' => $receipt->id,
                    'created' => $created,
                    'skipped' => $skipped,
                    'total' => $total,
                ];
            });
        } catch (\Throwable $e) {
            return back()->withErrors(['months' => $e->getMessage()])->withInput();
        }

        $warning = null;
        if (!empty($result['skipped'])) {
            $warning = "⚠️ بعض الشهور/التلاميذ كانو مخلّصين من قبل، تمّ تجاهلهم:<br>• "
                . implode("<br>• ", array_slice($result['skipped'], 0, 12));
            if (count($result['skipped']) > 12) {
                $warning .= "<br>… و +" . (count($result['skipped']) - 12) . " أخرى";
            }
        }

        return redirect()
            ->route('admin.finance.receipts.show', ['receipt' => $result['receipt_id']])
            ->with('success', 'Paiements enregistrés + reçu généré.')
            ->with('warning', $warning);
    }

    public function showReceipt(Receipt $receipt)
    {
        $receipt->load([
            'parent',
            'receivedBy',
            'payments.student.parentUser',
            'payments.student.classroom',
        ]);

        $computedTotal = $receipt->payments->sum('amount');

        if ((float)$receipt->total_amount <= 0 && $computedTotal > 0) {
            $receipt->total_amount = $computedTotal;
            $receipt->save();
        }

        return view('admin.finance.receipt', compact('receipt'));
    }

    public function parentStudents(User $parent)
{
    abort_unless($parent->role === 'parent', 404);

    $schoolId = app('current_school_id');

    // ✅ parent must belong to same school
    abort_unless((int)$parent->school_id === (int)$schoolId, 404);

    $students = Student::query()
        ->where('school_id', $schoolId)
        ->where('parent_user_id', $parent->id)
        ->with('feePlan')
        ->orderBy('full_name')
        ->get()
        ->map(function ($s) {
            $fp = $s->feePlan;

            $tuition   = (float)($fp->tuition_monthly ?? 0);
            $canteen   = (float)($fp->canteen_monthly ?? 0);
            $transport = (float)($fp->transport_monthly ?? 0);

            $monthly = $tuition + $canteen + $transport;

            return [
                'id' => $s->id,
                'full_name' => $s->full_name,
                'monthly_total' => $monthly,
                'details' => [
                    'tuition' => $tuition,
                    'canteen' => $canteen,
                    'transport' => $transport,
                ],
            ];
        });

    return response()->json([
        'count' => $students->count(),
        'students' => $students,
    ]);
}


    public function suggest(Request $request)
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) abort(403, 'School context missing.');

        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) return response()->json([]);

        // ✅ Scoped search (very important)
        $students = Student::query()
            ->where('school_id', $schoolId)
            ->with('parentUser:id,name,email')
            ->where(function ($w) use ($q) {
                $w->where('full_name', 'like', "%{$q}%")
                  ->orWhereHas('parentUser', function ($p) use ($q) {
                      $p->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                  });
            })
            ->limit(10)
            ->get(['id','full_name','parent_user_id']);

        $out = $students->map(function ($s) {
            $parent = $s->parentUser;
            return [
                'id' => $s->id,
                'label' => $s->full_name,
                'meta' => $parent ? ($parent->name . ' • ' . $parent->email) : null,
            ];
        });

        return response()->json($out);
    }

    public function unpaid()
    {
        return response()->json([]);
    }

    public function printStatement(Request $request)
    {
        abort(404);
    }

    public function searchParents(Request $request)
{
    $q = trim($request->get('q',''));
    if (strlen($q) < 2) {
        return response()->json([]);
    }

    $schoolId = app('current_school_id');

    $parents = User::where('school_id', $schoolId)
        ->where('role','parent')
        ->where(function ($w) use ($q) {
            $w->where('name','like',"%$q%")
              ->orWhere('email','like',"%$q%")
              ->orWhere('phone','like',"%$q%");
        })
        ->limit(10)
        ->get(['id','name','email']);

    return response()->json(
        $parents->map(fn($p) => [
            'id' => $p->id,
            'label' => $p->name,
            'meta' => $p->email,
        ])
    );
}

}
