<?php

namespace App\Http\Controllers;

use App\Models\PayrollPeriod;
use App\Models\PayrollRecord;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    private function canViewAll(): bool
    {
        return auth()->user()?->can('payroll.view_all')
            || auth()->user()?->can('payroll.manage')
            || false;
    }

    public function periods()
    {
        $periods = PayrollPeriod::orderByDesc('start_date')->paginate(15);

        return view('payroll.periods.index', compact('periods'));
    }

    public function showPeriod(PayrollPeriod $payrollPeriod)
    {
        $records = $payrollPeriod->records()->with('employee');
        if (! $this->canViewAll()) {
            $records->where('employee_id', auth()->user()?->employee?->id);
        }
        $this->audit->log('payroll.period_viewed', PayrollPeriod::class, $payrollPeriod->id);

        return view('payroll.periods.show', [
            'period' => $payrollPeriod,
            'records' => $records->paginate(15),
        ]);
    }

    public function showRecord(Request $request, PayrollRecord $payrollRecord)
    {
        if (! $this->canViewAll() && $payrollRecord->employee_id !== auth()->user()?->employee?->id) {
            abort(403);
        }
        $payrollRecord->load(['period', 'employee', 'payslip']);
        $this->audit->log('payroll.record_viewed', PayrollRecord::class, $payrollRecord->id);

        return view('payroll.records.show', compact('payrollRecord'));
    }
}
