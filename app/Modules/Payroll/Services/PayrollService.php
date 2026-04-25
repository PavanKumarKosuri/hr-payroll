<?php

namespace App\Modules\Payroll\Services;

use App\Models\Bonus;
use App\Models\EmployeeDeduction;
use App\Models\EmployeeLoan;
use App\Models\EmployeeSalaryTemplate;
use App\Models\LoanInstallment;
use App\Models\PayrollItem;
use App\Models\PayrollItemDeduction;
use App\Models\PayrollRun;
use App\Models\SalaryTemplate;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    /**
     * Generate payroll for a given month/year for all active employees who have a salary template.
     * @param array<string, mixed> $data
     */
    public function generateMonthlyPayroll(array $data): PayrollRun
    {
        $year  = (int) $data['payroll_year'];
        $month = (int) $data['payroll_month'];
        $userId = (int) ($data['processed_by'] ?? 0);

        $periodStart = Carbon::create($year, $month, 1)->startOfMonth();
        $periodEnd   = $periodStart->copy()->endOfMonth();

        return DB::transaction(function () use ($year, $month, $periodStart, $periodEnd, $userId): PayrollRun {
            // Get or create payroll run
            $run = PayrollRun::query()->firstOrCreate(
                ['pay_frequency' => 'monthly', 'period_start' => $periodStart->format('Y-m-d'), 'period_end' => $periodEnd->format('Y-m-d')],
                [
                    'payroll_year'  => $year,
                    'payroll_month' => $month,
                    'period_label'  => $periodStart->format('F Y'),
                    'pay_date'      => $periodEnd->format('Y-m-d'),
                    'status'        => 'draft',
                    'processed_by'  => $userId ?: null,
                    'processed_at'  => now(),
                ]
            );

            // Get employees with active salary templates for this period
            $assignments = EmployeeSalaryTemplate::query()
                ->with(['employee', 'salaryTemplate'])
                ->where('effective_from', '<=', $periodEnd->format('Y-m-d'))
                ->where(fn ($q) => $q->whereNull('effective_to')->orWhere('effective_to', '>=', $periodStart->format('Y-m-d')))
                ->get();

            $grossTotal = 0.0;
            $deductTotal = 0.0;
            $netTotal = 0.0;

            foreach ($assignments as $assignment) {
                $employee = $assignment->employee;
                $template = $assignment->salaryTemplate;

                if (!$employee || !$template) {
                    continue;
                }

                // Skip if already exists for this run
                if (PayrollItem::query()->where('payroll_run_id', $run->id)->where('employee_id', $employee->id)->exists()) {
                    continue;
                }

                $basic      = (float) $template->basic_salary;
                $allowance  = (float) $template->house_rent + (float) $template->medical_allowance + (float) $template->conveyance_allowance + (float) $template->other_allowance;

                // Bonuses this month
                $bonusTotal = (float) Bonus::query()
                    ->where('employee_id', $employee->id)
                    ->whereYear('bonus_date', $year)
                    ->whereMonth('bonus_date', $month)
                    ->sum('amount');

                // Loan deductions — pick due installments
                $loanDeduction = 0.0;
                $loanInstallments = LoanInstallment::query()
                    ->whereHas('loan', fn ($q) => $q->where('employee_id', $employee->id)->where('status', 'active'))
                    ->where('status', 'pending')
                    ->whereYear('due_date', $year)
                    ->whereMonth('due_date', $month)
                    ->get();
                foreach ($loanInstallments as $installment) {
                    $loanDeduction += (float) $installment->amount;
                }

                // Other deductions
                $otherDeductionAmount = 0.0;
                $activeDeductions = EmployeeDeduction::query()
                    ->where('employee_id', $employee->id)
                    ->where('is_active', true)
                    ->where('effective_from', '<=', $periodEnd->format('Y-m-d'))
                    ->where(fn ($q) => $q->whereNull('effective_to')->orWhere('effective_to', '>=', $periodStart->format('Y-m-d')))
                    ->get();

                foreach ($activeDeductions as $deduction) {
                    if ($deduction->calculation_type === 'percent') {
                        $otherDeductionAmount += ($basic * (float) $deduction->amount) / 100;
                    } else {
                        $otherDeductionAmount += (float) $deduction->amount;
                    }
                }

                // PF deduction
                $pfDeduction = ($basic * (float) $template->provident_fund_percent) / 100;
                // Tax deduction
                $taxDeduction = (($basic + $allowance) * (float) $template->tax_percent) / 100;

                $totalDeduction = $loanDeduction + $otherDeductionAmount + $pfDeduction + $taxDeduction;
                $netPayable     = $basic + $allowance + $bonusTotal - $totalDeduction;

                $item = PayrollItem::query()->create([
                    'payroll_run_id'            => $run->id,
                    'employee_id'               => $employee->id,
                    'pay_frequency'             => 'monthly',
                    'basic_salary'              => $basic,
                    'allowance_total'           => $allowance,
                    'bonus_total'               => $bonusTotal,
                    'loan_deduction'            => $loanDeduction,
                    'other_deduction'           => $otherDeductionAmount,
                    'provident_fund_deduction'  => $pfDeduction,
                    'tax_deduction'             => $taxDeduction,
                    'total_deduction'           => $totalDeduction,
                    'net_payable'               => max(0, $netPayable),
                    'payment_status'            => 'pending',
                ]);

                // Record individual deductions
                foreach ($activeDeductions as $deduction) {
                    $amt = $deduction->calculation_type === 'percent' ? ($basic * (float) $deduction->amount) / 100 : (float) $deduction->amount;
                    PayrollItemDeduction::query()->create([
                        'payroll_item_id'       => $item->id,
                        'employee_deduction_id' => $deduction->id,
                        'deduction_type'        => $deduction->deduction_type,
                        'amount'                => $amt,
                        'reason'                => $deduction->reason,
                    ]);
                }

                $grossTotal  += $basic + $allowance + $bonusTotal;
                $deductTotal += $totalDeduction;
                $netTotal    += max(0, $netPayable);
            }

            // Update run totals
            $run->update([
                'gross_total'     => $grossTotal,
                'deduction_total' => $deductTotal,
                'net_total'       => $netTotal,
                'status'          => 'generated',
            ]);

            return $run;
        });
    }

    public function approveRun(PayrollRun $run): void
    {
        $run->update(['status' => 'approved']);
        $run->items()->update(['payment_status' => 'approved']);
    }

    public function markPaid(PayrollRun $run): void
    {
        $run->update(['status' => 'paid']);
        $run->items()->update(['payment_status' => 'paid']);
    }

    /** @param array<string, mixed> $data */
    public function createSalaryTemplate(array $data): SalaryTemplate
    {
        return SalaryTemplate::query()->create($data);
    }

    public function updateSalaryTemplate(SalaryTemplate $template, array $data): void
    {
        $template->update($data);
    }

    public function deleteSalaryTemplate(SalaryTemplate $template): void
    {
        $template->delete();
    }
}
