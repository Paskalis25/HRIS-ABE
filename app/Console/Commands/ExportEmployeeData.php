<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Services\AuditLogger;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('app:export-employee-data {--employee-id= : Employee ID} {--email= : Email karyawan} {--requester-id= : User yang meminta} {--file= : Path output JSON}')]
#[Description('Mengekspor data karyawan sesuai hak akses dan mencatat audit')]
class ExportEmployeeData extends Command
{
    public function handle(AuditLogger $audit): int
    {
        $employeeId = $this->option('employee-id');
        $email = $this->option('email');
        $employee = $employeeId
            ? Employee::find($employeeId)
            : Employee::where('email', $email)->first();
        if (! $employee) {
            $this->error('Karyawan tidak ditemukan.');

            return self::FAILURE;
        }

        $employee->load([
            'department', 'position', 'manager', 'employmentRecords',
            'user', 'employmentRecords',
        ]);

        $data = [
            'employee' => [
                'id' => $employee->id,
                'employee_number' => $employee->employee_number,
                'name' => $employee->full_name,
                'email' => $employee->email,
                'phone' => $employee->phone,
                'status' => $employee->employment_status,
                'hire_date' => optional($employee->hire_date)->toDateString(),
                'department' => $employee->department?->name,
                'position' => $employee->position?->title,
                'manager' => $employee->manager?->full_name,
            ],
            'employment_records' => $employee->employmentRecords->map(fn ($record) => [
                'event_type' => $record->event_type,
                'effective_date' => $record->effective_date->toDateString(),
                'new_department_id' => $record->new_department_id,
                'new_position_id' => $record->new_position_id,
            ])->values()->all(),
            'leave_requests' => $employee->load('leaveRequests')->leaveRequests->map(fn ($leave) => [
                'leave_type_id' => $leave->leave_type_id,
                'start_date' => $leave->start_date->toDateString(),
                'end_date' => $leave->end_date->toDateString(),
                'days' => $leave->days,
                'status' => $leave->status,
            ])->values()->all(),
            'payroll_records' => $employee->load('payrollRecords')->payrollRecords->map(fn ($record) => [
                'period_id' => $record->payroll_period_id,
                'gross' => $record->gross,
                'deductions' => $record->deductions,
                'net' => $record->net,
                'status' => $record->status,
            ])->values()->all(),
            'documents' => $employee->getMedia('documents')->map(fn ($media) => [
                'name' => $media->file_name,
                'created_at' => $media->created_at?->toIso8601String(),
            ])->values()->all(),
        ];

        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $file = $this->option('file');
        if ($file) {
            File::put($file, $json);
            $this->info('Data diekspor ke '.$file);
        } else {
            $this->line($json);
        }

        $audit->log('privacy.employee_data_exported', Employee::class, $employee->id, [
            'requester_id' => $this->option('requester-id'),
            'file' => $file ? basename($file) : null,
        ]);

        return self::SUCCESS;
    }
}
