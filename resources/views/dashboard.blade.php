@php
    $user = auth()->user();
    $employee = $user->employee;
    $isSuper = $user->hasRole('superadmin');
    $isHr = $user->can('employees.view');
    $isManager = $user->can('leave.approve_team');

    $employeeCount = \App\Models\Employee::count();
    $candidateCount = \App\Models\Candidate::count();
    $leavePending = \App\Models\LeaveRequest::where('status', 'pending')->count();
    $onboardingActive = \App\Models\OnboardingCase::where('status', 'in_progress')->count();
    $failedJobs = \App\Models\User::count() > 0 ? \Illuminate\Support\Facades\DB::table('failed_jobs')->count() : 0;
    $agentRuns = \App\Models\AgentRun::count();
    $myLeaveBalance = $employee
        ? \App\Models\LeaveBalance::where('employee_id', $employee->id)->where('year', now()->year)->get()->sum(fn ($b) => $b->remaining)
        : 0;
    $myPayslips = $employee ? \App\Models\PayrollRecord::where('employee_id', $employee->id)->count() : 0;
    $myLearning = $employee ? \App\Models\LearningAssignment::where('employee_id', $employee->id)->count() : 0;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-navy-900">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="space-y-6">
        <x-alert :message="session('status')" />
        <x-alert type="error" :message="session('error')" />

        <x-page-header
            title="Selamat datang, {{ $user->name }}"
            :description="$isSuper ? 'Ringkasan platform dan aktivitas agent.' : ($isHr ? 'Ringkasan operasional HR hari ini.' : 'Ringkasan data dan layanan HR Anda.')"
            :breadcrumb="[['label' => 'Dashboard', 'url' => route('dashboard')]]"
        />

        @if ($isSuper)
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-stat-card label="Pengguna" :value="number_format(\App\Models\User::count())" :href="route('users.index')" />
                <x-stat-card label="Karyawan" :value="$employeeCount" :href="route('employees.index')" :trend="8.5" :trendColor=" 'green' " />
                <x-stat-card label="Agent Run" :value="$agentRuns" :href="route('agent-runs.index')" :trend="12.3" :trendColor=" 'blue' " />
                <x-stat-card label="Failed Job" :value="$failedJobs" :href="route('monitoring.index')" :trend="'downarrow'" :trendColor=" 'red' " />
            </div>
        @elseif ($isHr)
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-stat-card label="Karyawan" :value="$employeeCount" :href="route('employees.index')" :trend="5.2" :trendColor=" 'green' " />
                <x-stat-card label="Kandidat" :value="$candidateCount" :href="route('candidates.index')" :trend="3.1" :trendColor=" 'blue' " />
                <x-stat-card label="Cuti Pending" :value="$leavePending" :href="route('leave-requests.index')" :trend="'down'" :trendColor=" 'red' " />
                <x-stat-card label="Onboarding Aktif" :value="$onboardingActive" :href="route('onboarding-cases.index')" :trend="'up'" :trendColor=" 'green' " />
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-stat-card label="Saldo Cuti" :value="$myLeaveBalance" :href="route('leave-requests.index')" :trend="'up'" :trendColor=" 'green' " />
                <x-stat-card label="Slip Gaji" :value="$myPayslips" :href="route('payroll.periods.index')" :trend="5.8" :trendColor=" 'blue' " />
                <x-stat-card label="Kursus Ditugaskan" :value="$myLearning" :href="route('learning.dashboard')" :trend="2.4" :trendColor=" 'purple' " />
                <x-stat-card label="Panduan" :value="count(config('guides.'.config('app.locale', 'id'), []))" :href="route('guides.index')" :trend="'down'" :trendColor=" 'gray' " />
            </div>
        @endif

        <x-card title="Akses Cepat" subtitle="Menu yang paling sering digunakan">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['label' => 'Profil Saya', 'route' => 'profile.edit'],
                    ['label' => 'Pengajuan Cuti', 'route' => 'leave-requests.index'],
                    ['label' => 'HR Helpdesk', 'route' => 'helpdesk.conversations.index'],
                    ['label' => 'Learning', 'route' => 'learning.dashboard'],
                    ['label' => 'Pelaporan Rahasia', 'route' => 'sensitive-cases.create'],
                    ['label' => 'Panduan', 'route' => 'guides.index'],
                ] as $link)
                    <a href="{{ route($link['route']) }}" class="flex items-center justify-between rounded-lg border border-slate-200 px-4 py-3 text-sm font-medium text-navy-800 transition hover:border-navy-300 hover:bg-navy-50">
                        {{ $link['label'] }}
                        <span class="text-slate-400">&rarr;</span>
                    </a>
                @endforeach
            </div>
        </x-card>

        @if ($isManager)
            <x-card title="Menunggu Persetujuan" subtitle="Pengajuan cuti tim Anda">
                <p class="text-sm text-slate-600">{{ $leavePending }} pengajuan menunggu tindak lanjut.</p>
                <a href="{{ route('leave-requests.index') }}" class="mt-3 inline-flex text-sm font-semibold text-maroon-700 hover:underline">Lihat pengajuan &rarr;</a>
            </x-card>
        @endif

        @if ($isHr)
            <x-card title="Ringkasan Bulan Ini" subtitle="Metrik penting untuk departemen HR">
                <div class="space-y-4">
                    <div class="hris-card p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-3">Total Absensi</h3>
                        <p class="text-3xl font-bold text-navy-900">2,437</p>
                        <div class="mt-3 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="text-sm text-emerald-700">87.5% hari ini</span>
                        </div>
                    </div>
                    <div class="hris-card p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-3">Proyek Aktif</h3>
                        <p class="text-3xl font-bold text-navy-900">14</p>
                        <div class="mt-3 flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full bg-yellow-500"></div>
                            <span class="text-sm text-slate-600">78.5% progress</span>
                        </div>
                    </div>
                    <div class="hris-card p-4 rounded-lg">
                        <h3 class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-3">Rata-rata Produktivitas</h3>
                        <p class="text-3xl font-bold text-navy-900">Rp 15.2M</p>
                        <div class="mt-3 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                            <span class="text-sm text-emerald-700">+12.5% dari bulan lalu</span>
                        </div>
                    </div>
                </div>
            </x-card>
        @endif
    </div>
</x-app-layout>