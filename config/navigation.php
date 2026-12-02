<?php

return [
    'groups' => [
        [
            'label' => 'Ringkasan',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'home'],
            ],
        ],
        [
            'label' => 'Layanan Karyawan',
            'items' => [
                ['label' => 'Profil Saya', 'route' => 'profile.edit', 'icon' => 'user'],
                ['label' => 'Pengajuan Cuti', 'route' => 'leave-requests.index', 'icon' => 'calendar'],
                ['label' => 'Benefit', 'route' => 'benefit-policies.index', 'icon' => 'heart'],
                ['label' => 'Slip Gaji', 'route' => 'payroll.periods.index', 'icon' => 'wallet'],
                ['label' => 'Learning', 'route' => 'learning.dashboard', 'icon' => 'book'],
                ['label' => 'HR Helpdesk', 'route' => 'helpdesk.conversations.index', 'icon' => 'chat'],
                ['label' => 'Pelaporan Rahasia', 'route' => 'sensitive-cases.create', 'icon' => 'shield'],
                ['label' => 'Panduan', 'route' => 'guides.index', 'icon' => 'book'],
            ],
        ],
        [
            'label' => 'Operasional HR',
            'permissions_any' => ['employees.view', 'recruitment.view', 'leave.manage', 'payroll.view_all', 'performance.manage_cycle'],
            'items' => [
                ['label' => 'Karyawan', 'route' => 'employees.index', 'icon' => 'users', 'permission' => 'employees.view'],
                [
                    'label' => 'Struktur Organisasi',
                    'icon' => 'sitemap',
                    'children' => [
                        ['label' => 'Departemen', 'route' => 'departments.index', 'permission' => 'employees.view'],
                        ['label' => 'Jabatan', 'route' => 'positions.index', 'permission' => 'employees.view'],
                    ],
                ],
                [
                    'label' => 'Recruitment',
                    'icon' => 'briefcase',
                    'permission' => 'recruitment.view',
                    'children' => [
                        ['label' => 'Kebutuhan Posisi', 'route' => 'job-requisitions.index'],
                        ['label' => 'Kandidat', 'route' => 'candidates.index'],
                        ['label' => 'Lamaran', 'route' => 'candidate-applications.index'],
                    ],
                ],
                ['label' => 'Onboarding', 'route' => 'onboarding-cases.index', 'icon' => 'clipboard', 'permission' => 'onboarding.view'],
                [
                    'label' => 'Cuti & Benefit',
                    'icon' => 'calendar',
                    'children' => [
                        ['label' => 'Pengajuan Cuti', 'route' => 'leave-requests.index', 'permission' => 'leave.manage'],
                        ['label' => 'Jenis Cuti', 'route' => 'leave-types.index', 'permission' => 'leave.manage'],
                        ['label' => 'Kebijakan Benefit', 'route' => 'benefit-policies.index', 'permission' => 'helpdesk.manage'],
                    ],
                ],
                ['label' => 'Payroll', 'route' => 'payroll.periods.index', 'icon' => 'wallet', 'permission' => 'payroll.view_all'],
                ['label' => 'Skill Matrix', 'route' => 'skills.index', 'icon' => 'book', 'permission' => 'learning.manage'],
                ['label' => 'Kursus', 'route' => 'learning-courses.index', 'icon' => 'book', 'permission' => 'learning.manage'],
                ['label' => 'Performance', 'route' => 'performance.cycles.index', 'icon' => 'chart', 'permission' => 'performance.manage_cycle'],
                ['label' => 'Data HR', 'route' => 'hr-data.discrepancies', 'icon' => 'shield', 'permission' => 'employees.view_sensitive'],
                ['label' => 'Kasus Sensitif', 'route' => 'sensitive-cases.index', 'icon' => 'shield', 'permission' => 'sensitive_cases.view_assigned'],
            ],
        ],
        [
            'label' => 'Pengelolaan',
            'permissions_any' => ['helpdesk.manage', 'knowledge.manage', 'agents.configure'],
            'items' => [
                ['label' => 'Agent AI', 'route' => 'agent-runs.index', 'icon' => 'cog', 'permission' => 'agents.configure'],
                ['label' => 'Tiket Helpdesk', 'route' => 'helpdesk-tickets.index', 'icon' => 'chat', 'permission' => 'helpdesk.manage'],
                ['label' => 'Pengetahuan HR', 'route' => 'knowledge-documents.index', 'icon' => 'book', 'permission' => 'knowledge.manage'],
            ],
        ],
        [
            'label' => 'Platform',
            'permissions_any' => ['users.manage', 'integrations.manage', 'audit.view'],
            'items' => [
                ['label' => 'Pengguna & Role', 'route' => 'users.index', 'icon' => 'users', 'permission' => 'users.manage'],
                ['label' => 'Integrasi', 'route' => 'integrations.index', 'icon' => 'cog', 'permission' => 'integrations.manage'],
                ['label' => 'Audit Log', 'route' => 'audit-logs.index', 'icon' => 'shield', 'permission' => 'audit.view'],
                ['label' => 'Monitoring', 'route' => 'monitoring.index', 'icon' => 'chart', 'permission' => 'audit.view'],
            ],
        ],
    ],
];
