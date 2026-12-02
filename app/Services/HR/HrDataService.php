<?php

namespace App\Services\HR;

use App\Models\Employee;
use App\Models\HrDataDiscrepancy;
use Illuminate\Support\Facades\DB;

class HrDataService
{
    public function detect(): int
    {
        $created = 0;
        $seen = [];

        foreach (Employee::all() as $employee) {
            foreach (['email', 'phone', 'hire_date'] as $field) {
                if (empty($employee->{$field})) {
                    $created += $this->record($employee, $field, null, 'Field wajib kosong', 'internal');
                }
            }
            if ($employee->email) {
                if (isset($seen[$employee->email])) {
                    $created += $this->record($employee, 'email', $employee->email, 'Email duplikat antar karyawan', 'internal');
                }
                $seen[$employee->email] = true;
            }
            if ($employee->employment_status === 'active' && $employee->termination_date) {
                $created += $this->record($employee, 'employment_status', 'active', 'Status aktif dengan tanggal terminasi', 'internal');
            }
        }

        return $created;
    }

    private function record(Employee $employee, string $field, ?string $value, string $note, string $source): int
    {
        $exists = HrDataDiscrepancy::where('employee_id', $employee->id)
            ->where('field', $field)
            ->where('status', 'open')
            ->exists();
        if ($exists) {
            return 0;
        }

        DB::table('hr_data_discrepancies')->insert([
            'employee_id' => $employee->id,
            'source_system' => $source,
            'field' => $field,
            'current_value' => $value,
            'conflicting_value' => $note,
            'status' => 'open',
            'detected_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return 1;
    }
}
