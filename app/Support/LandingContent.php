<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Editable content of the landing page. Each section's defaults live here; once a
 * section is saved in admin, the saved copy (in the settings table) is used instead.
 *
 * Text can use {year} (this year), {since} (the year in company details) and
 * {years} (years since then); they are filled in when the page is shown.
 */
class LandingContent
{
    /**
     * How each section is edited. 'object' sections are one set of fields; 'list'
     * sections are repeating items. Field types: text, textarea, icon, lines (one
     * entry per line) and projects (tick the systems that apply). Fields are
     * required unless 'required' => false; 'rules' adds validation rules.
     */
    public static function sections(): array
    {
        return [
            'hero' => [
                'label' => 'Hero', 'icon' => 'sparkles', 'anchor' => 'top', 'type' => 'object',
                'description' => 'The first thing visitors see: badge, rotating words and the line under the heading.',
                'fields' => [
                    'badge' => ['label' => 'Badge highlight', 'type' => 'text', 'help' => 'Short gold label, e.g. "8 systems live".'],
                    'badge_text' => ['label' => 'Badge text', 'type' => 'text'],
                    'badge_text_short' => ['label' => 'Badge text on phones', 'type' => 'text'],
                    'words' => ['label' => 'Rotating words', 'type' => 'lines', 'help' => 'One per line. Shown after "Business systems that run your".'],
                    'subtitle' => ['label' => 'Introduction', 'type' => 'textarea'],
                ],
            ],
            'stack' => [
                'label' => 'Technology strip', 'icon' => 'command-line', 'anchor' => 'top', 'type' => 'object',
                'description' => 'The scrolling list of technologies under the hero.',
                'fields' => [
                    'items' => ['label' => 'Technologies', 'type' => 'lines', 'help' => 'One per line.'],
                ],
            ],
            'stats' => [
                'label' => 'Figures', 'icon' => 'chart-bar', 'anchor' => 'top', 'type' => 'list', 'title' => 'label',
                'description' => 'The row of large numbers. Four fit best.',
                'fields' => [
                    'value' => ['label' => 'Number', 'type' => 'text', 'rules' => ['regex:/^(\d{1,9}|\{years\})$/'], 'help' => 'A whole number, or {years} for years since the year in company details.'],
                    'suffix' => ['label' => 'After the number', 'type' => 'text', 'required' => false, 'help' => 'e.g. % or " yrs".'],
                    'label' => ['label' => 'Description', 'type' => 'text'],
                ],
            ],
            'projects' => [
                'label' => 'Selected work', 'icon' => 'briefcase', 'anchor' => 'work', 'type' => 'list', 'title' => 'name', 'keyed' => true,
                'description' => 'The systems shown as tabs, and the columns of the capability table.',
                'fields' => [
                    'name' => ['label' => 'Name', 'type' => 'text'],
                    'icon' => ['label' => 'Icon', 'type' => 'icon'],
                    'purpose' => ['label' => 'One-line purpose', 'type' => 'text'],
                    'summary' => ['label' => 'Summary', 'type' => 'textarea'],
                    'users' => ['label' => 'Users', 'type' => 'text'],
                    'scale' => ['label' => 'Scale', 'type' => 'text'],
                    'features' => ['label' => 'Features', 'type' => 'lines', 'help' => 'One per line.'],
                    'tech' => ['label' => 'Technologies', 'type' => 'lines', 'help' => 'One per line.'],
                ],
            ],
            'matrix' => [
                'label' => 'Capability table', 'icon' => 'table-cells', 'anchor' => 'work', 'type' => 'list', 'title' => 'label',
                'description' => 'Rows of the "Capabilities across our web systems" table. Tick the systems that have each one.',
                'fields' => [
                    'label' => ['label' => 'Capability', 'type' => 'text'],
                    'projects' => ['label' => 'Systems with this capability', 'type' => 'projects', 'required' => false],
                ],
            ],
            'automations' => [
                'label' => 'Automation', 'icon' => 'cpu-chip', 'anchor' => 'automation', 'type' => 'list', 'title' => 'name', 'keyed' => true,
                'description' => 'The bots and tools in the "Paperwork that handles itself" section.',
                'fields' => [
                    'name' => ['label' => 'Name', 'type' => 'text'],
                    'icon' => ['label' => 'Icon', 'type' => 'icon'],
                    'tag' => ['label' => 'Tag', 'type' => 'text', 'help' => 'Small label in the corner, e.g. "Scheduled bot".'],
                    'summary' => ['label' => 'Summary', 'type' => 'textarea'],
                    'flow' => ['label' => 'Steps', 'type' => 'lines', 'help' => 'One per line, in order.'],
                    'features' => ['label' => 'Features', 'type' => 'lines', 'help' => 'One per line.'],
                    'tech' => ['label' => 'Technologies', 'type' => 'lines', 'help' => 'One per line.'],
                ],
            ],
            'process' => [
                'label' => 'How we work', 'icon' => 'arrow-path', 'anchor' => 'process', 'type' => 'list', 'title' => 'title',
                'description' => 'The numbered steps of the delivery process.',
                'fields' => [
                    'title' => ['label' => 'Step', 'type' => 'text'],
                    'icon' => ['label' => 'Icon', 'type' => 'icon'],
                    'text' => ['label' => 'Description', 'type' => 'textarea'],
                ],
            ],
            'modernise' => [
                'label' => 'Before and after', 'icon' => 'arrows-right-left', 'anchor' => 'process', 'type' => 'list', 'title' => 'area',
                'description' => 'The "Still running on software nobody patches?" comparison.',
                'fields' => [
                    'area' => ['label' => 'Area', 'type' => 'text'],
                    'before' => ['label' => 'Before (old system)', 'type' => 'text'],
                    'after' => ['label' => 'After (with us)', 'type' => 'text'],
                ],
            ],
            'faqs' => [
                'label' => 'FAQ', 'icon' => 'question-mark-circle', 'anchor' => 'faq', 'type' => 'list', 'title' => 'q',
                'description' => 'Questions and answers near the bottom of the page.',
                'fields' => [
                    'q' => ['label' => 'Question', 'type' => 'text'],
                    'a' => ['label' => 'Answer', 'type' => 'textarea'],
                ],
            ],
        ];
    }

    public static function defaults(): array
    {
        return [
            'hero' => [
                'badge' => '8 systems live',
                'badge_text' => 'Trusted by a national construction workforce organisation',
                'badge_text_short' => 'Trusted in construction',
                'words' => ['payroll', 'payments', 'claims', 'bookings', 'stock', 'helpdesk', 'paperwork'],
                'subtitle' => 'We design, build and maintain custom web applications that digitise manual work, take payments online and connect to the systems you already run. Malaysian rules built in, enterprise security as standard.',
            ],

            'stack' => ['items' => ['Laravel', 'PHP', 'Livewire', 'Flux UI', 'Tailwind CSS', 'MySQL / MariaDB', 'Billplz FPX', 'toyyibPay', 'Brevo', 'DomPDF', 'Laravel Excel', 'Chart.js', 'Spatie Permission', 'Pest PHP', 'Schedule-X', 'Python', 'Tesseract OCR', 'OpenAI', 'Streamlit', 'pdfplumber']],

            'stats' => [
                ['value' => 8, 'suffix' => '', 'label' => 'Systems and automations running in production'],
                ['value' => 81, 'suffix' => '', 'label' => 'Data models designed across our web systems'],
                ['value' => '{years}', 'suffix' => ' yrs', 'label' => 'Maintaining and extending enterprise systems'],
                ['value' => 100, 'suffix' => '%', 'label' => 'Of our web systems keep a full audit trail of changes'],
            ],

            'projects' => [
                [
                    'key' => 'esalary', 'icon' => 'banknotes', 'name' => 'e-Salary',
                    'purpose' => 'Payroll submission and online payment collection portal',
                    'summary' => 'Contractors submit monthly timesheets and overtime, receive a system-calculated invoice and pay online. Staff monitor submissions, payments and outstanding amounts across every contractor from one portal.',
                    'users' => 'Contractors, admin, finance, management', 'scale' => '34 data models · 19 service modules',
                    'features' => [
                        'Salary engine following Malaysian rules: EPF, SOCSO table and overtime rates',
                        'Online payment through Billplz FPX with callbacks and scheduled sync',
                        'Pro forma invoices, tax invoices and receipts generated as PDF',
                        'Automatic overdue penalties and payment reminders',
                        'Five user roles, each with its own dashboard',
                        'Brevo e-mail with delivery tracking and a searchable log',
                    ],
                    'tech' => ['Laravel', 'Livewire', 'Flux UI', 'Billplz', 'Brevo API', 'DomPDF', 'Laravel Excel'],
                ],
                [
                    'key' => 'ebooking', 'icon' => 'calendar-days', 'name' => 'e-Booking',
                    'purpose' => 'Resource booking and vehicle fleet management',
                    'summary' => 'Replaces manual booking of meeting rooms, IT equipment and vehicles with a calendar-based workflow, and keeps a full record of how each vehicle is used and maintained.',
                    'users' => 'Staff, admin, super admin', 'scale' => '19 data models · 3 asset types',
                    'features' => [
                        'Drag-and-drop calendar for bookings and vehicle events',
                        'QR code per asset, scanned on site to complete a booking',
                        'Fuel logs, odometer readings, maintenance and inspections',
                        'Automatic reminders for incomplete bookings',
                        'Reports in PDF, Excel and CSV with report history',
                        'Granular roles and permissions per module',
                    ],
                    'tech' => ['Laravel', 'Livewire + Volt', 'Flux UI', 'Schedule-X', 'Chart.js', 'QR codes'],
                ],
                [
                    'key' => 'etuntutan', 'icon' => 'shield-check', 'name' => 'e-Tuntutan',
                    'purpose' => 'Foreign worker insurance claim management',
                    'summary' => 'Manages insurance claims from the employer\'s first submission through insurer review, payment to beneficiaries and case closure, giving officers and employers one shared view of every claim.',
                    'users' => 'Employers, persons-in-charge, admin', 'scale' => '10 data models · 9 notification types',
                    'features' => [
                        'Three claim types in one workflow, including PERKESO',
                        'Configurable document checklists per claim type',
                        'Review, decision and appeal workflow',
                        'Payment tracking through to disbursement',
                        'Automated e-mail at every stage of the claim',
                        'Secure document storage for authorised users only',
                    ],
                    'tech' => ['Laravel', 'Livewire', 'Flux UI', 'Spatie Permission', 'DomPDF', 'Notifications'],
                ],
                [
                    'key' => 'aduan', 'icon' => 'lifebuoy', 'name' => 'Sistem Aduan',
                    'purpose' => 'Complaint and helpdesk ticketing system',
                    'summary' => 'Every complaint becomes a numbered ticket that is routed to the right department, assigned to staff and followed until it is resolved and closed.',
                    'users' => 'Staff, admin', 'scale' => '9 data models · 9 notification types',
                    'features' => [
                        'Automatic running ticket numbers such as TKT-{year}-00001',
                        'Seven-day resolution target with overdue indicators',
                        'Assignment to one or more staff with notifications',
                        'Public status page so complainants can check progress',
                        'Full activity log from creation to closure',
                        'Dashboard charts for ticket volume and status',
                    ],
                    'tech' => ['Laravel', 'Livewire', 'Flux UI', 'Chart.js', 'Laravel Mail', 'Scheduler'],
                ],
                [
                    'key' => 'stock', 'icon' => 'archive-box', 'name' => 'Stock Inventory',
                    'purpose' => 'Safety equipment stock and distribution system',
                    'summary' => 'Tracks safety helmets and t-shirts from central stock to regional centres and out to contractors, so every item handed out is counted and every centre\'s balance is known.',
                    'users' => 'Staff, admin', 'scale' => '9 data models · 6 admin modules',
                    'features' => [
                        'Helmets and t-shirts tracked separately across regions and warehouses',
                        'Distribution form that deducts from central stock or regional centre storage',
                        'Stock availability checked before every distribution is saved',
                        'QR codes for distribution, scanned on site, with rate limiting',
                        'Full stock history for every adjustment',
                        'Analytics dashboard, with Excel and PDF export of distributions',
                    ],
                    'tech' => ['Laravel', 'Livewire + Volt', 'Flux UI Pro', 'QR codes', 'PhpSpreadsheet', 'DomPDF'],
                ],
            ],

            'matrix' => [
                ['label' => 'Role-based access control', 'projects' => ['esalary', 'ebooking', 'etuntutan', 'aduan']],
                ['label' => 'Automated e-mail notifications', 'projects' => ['esalary', 'ebooking', 'etuntutan', 'aduan']],
                ['label' => 'Dashboards and statistics', 'projects' => ['esalary', 'ebooking', 'etuntutan', 'aduan', 'stock']],
                ['label' => 'Activity and audit trail', 'projects' => ['esalary', 'ebooking', 'etuntutan', 'aduan', 'stock']],
                ['label' => 'Secure file upload and storage', 'projects' => ['esalary', 'ebooking', 'etuntutan', 'aduan']],
                ['label' => 'Scheduled reminders and background jobs', 'projects' => ['esalary', 'ebooking', 'aduan']],
                ['label' => 'PDF document generation', 'projects' => ['esalary', 'ebooking', 'etuntutan', 'stock']],
                ['label' => 'Excel and CSV export', 'projects' => ['esalary', 'ebooking', 'stock']],
                ['label' => 'Online payment gateway', 'projects' => ['esalary']],
                ['label' => 'External system and API integration', 'projects' => ['esalary']],
                ['label' => 'QR code workflow', 'projects' => ['ebooking', 'stock']],
            ],

            'automations' => [
                [
                    'key' => 'epass', 'icon' => 'cpu-chip', 'name' => 'ePass TP Upload Bot', 'tag' => 'Scheduled bot',
                    'summary' => 'Runs every morning on its own. It reads worker ePass and Green Card PDFs, files each one under the right worker, uploads it, updates the record and tells the contractor.',
                    'flow' => ['Read PDFs', 'Extract passport & expiry', 'Rename', 'FTP upload', 'API update', 'Email contractor'],
                    'features' => [
                        'Reads passport no, name, nationality, VP no, expiry and years in Malaysia',
                        'Renames files to a standard format, e.g. passport - name - 8Y_ePass.pdf',
                        'Daily scheduler, plus a one-click manual run',
                        'Excel run report and dated Done / Failed archive',
                    ],
                    'tech' => ['Python', 'pdfplumber', 'PyMySQL', 'FTP', 'REST API', 'SMTP'],
                ],
                [
                    'key' => 'payslip', 'icon' => 'scissors', 'name' => 'Payslip PDF Splitter', 'tag' => 'Feeds e-Salary',
                    'summary' => 'Turns one bulk payroll PDF into individual payslips, groups them by contractor and publishes them to e-Salary so contractors can download them.',
                    'flow' => ['Bulk PDF', 'Split per worker', 'Match contractor', 'FTP upload', 'Notify e-Salary'],
                    'features' => [
                        'Reads name, department, IC / passport and pay period from every page',
                        'Looks up each worker\'s contractor through the e-Salary API',
                        'Uploads and notifies e-Salary to publish the payslips',
                        'Desktop app and web version, with an Excel report',
                    ],
                    'tech' => ['Python', 'pypdf', 'pdfplumber', 'FTP', 'REST API', 'openpyxl'],
                ],
                [
                    'key' => 'validator', 'icon' => 'document-magnifying-glass', 'name' => 'Document Validator', 'tag' => 'OCR + AI',
                    'summary' => 'Checks thousands of safety certificates in one run. It downloads each document, reads it with OCR and confirms it was issued by an approved body.',
                    'flow' => ['Excel of links', 'Download', 'OCR', 'Match issuer', 'AI second check', 'Report'],
                    'features' => [
                        'Recognises 12 safety passport issuers, SKK certificates and approved agencies',
                        'Fixes rotated scans and tolerates typos with fuzzy matching',
                        'AI vision double-checks documents OCR is unsure about',
                        'Parallel processing, caching, and Excel + HTML reports in a web UI',
                    ],
                    'tech' => ['Python', 'Tesseract OCR', 'OpenAI', 'Streamlit', 'Plotly', 'pandas'],
                ],
            ],

            'process' => [
                ['title' => 'Assess', 'icon' => 'magnifying-glass', 'text' => 'We review your current process, data and any existing system, so scope and risks are clear before work begins.'],
                ['title' => 'Design', 'icon' => 'squares-2x2', 'text' => 'We map roles, workflows, notifications and reports, then agree screens with the people who will use them.'],
                ['title' => 'Build', 'icon' => 'code-bracket', 'text' => 'We build on current, supported Laravel and PHP releases with proven components for login, roles, documents and reporting, under Git with automated tests.'],
                ['title' => 'Migrate and integrate', 'icon' => 'arrows-right-left', 'text' => 'We move existing data and connect legacy databases and third-party services, checked in a staging environment first.'],
                ['title' => 'Launch and hand over', 'icon' => 'rocket-launch', 'text' => 'We go live with documentation and user training, then stay on to maintain and extend the system.'],
            ],

            'modernise' => [
                ['area' => 'Secure login', 'before' => 'Readable passwords, no session timeout', 'after' => 'Hashed passwords, session expiry, 2FA for admins'],
                ['area' => 'Access control', 'before' => 'Users can raise their own access', 'after' => 'Server-side roles and permissions'],
                ['area' => 'Audit trail', 'before' => 'No record of who did what', 'after' => 'Activity log and per-record history'],
                ['area' => 'E-mail', 'before' => 'Fails silently', 'after' => 'Delivery tracking and a searchable log'],
                ['area' => 'Mobile', 'before' => 'Unusable on a phone', 'after' => 'Responsive screens and QR scanning'],
                ['area' => 'Releases', 'before' => 'Files copied and dated, tested on live data', 'after' => 'Git, automated tests and a staging environment'],
            ],

            'faqs' => [
                ['q' => 'What kind of systems do you build?', 'a' => 'Custom web-based business systems that replace manual or spreadsheet processes: submissions, approvals, claims, bookings, ticketing, invoicing and payment collection, with dashboards and reports for management.'],
                ['q' => 'Can you take over or replace an existing system?', 'a' => 'Yes. We have maintained an older enterprise system since {since} and assessed its code and server configuration in full. We plan migrations around your live operations and check migrated data against the old system before go-live.'],
                ['q' => 'Which payment gateways do you work with?', 'a' => 'Billplz (FPX online banking) runs in production in e-Salary, including gateway callbacks, scheduled status sync and reconciliation. Other gateways with an API can be integrated using the same approach.'],
                ['q' => 'Can you automate repetitive document work?', 'a' => 'Yes. We build Python bots that read PDFs and scanned documents, rename and file them, upload them, update your systems through their APIs and email the right people, on a schedule or on demand. Our bots handle worker passes, payslips and safety certificates in daily production.'],
                ['q' => 'How long does a project take?', 'a' => 'It depends on scope. Login, roles and permissions, notifications, document handling and reporting are already built and proven in our systems, so much of the groundwork is done. You receive a timeline after the assessment.'],
                ['q' => 'How do you keep systems secure?', 'a' => 'Hashed passwords and session expiry, server-side roles and permissions, CSRF protection, e-mail verification, activity logs, HTTPS enforced, databases kept off the public internet, and two-factor authentication for administrators.'],
                ['q' => 'What happens after launch?', 'a' => 'We provide documentation, user training and a proper handover so the system does not depend on one or two people. We also offer ongoing maintenance and new features as your needs grow.'],
            ],
        ];
    }

    /** A section as stored (or its default), placeholders left as they are. For editing. */
    public static function raw(string $section): array
    {
        return Setting::get(self::key($section)) ?? self::defaults()[$section];
    }

    /** A section ready to show on the page, with {year}, {since} and {years} filled in. */
    public static function get(string $section): array
    {
        $since = (int) config('site.since');
        $fill = [
            '{year}' => (string) now()->year,
            '{since}' => (string) $since,
            '{years}' => (string) max(1, now()->year - $since),
        ];

        $walk = function ($value) use (&$walk, $fill) {
            return is_array($value) ? array_map($walk, $value) : (is_string($value) ? strtr($value, $fill) : $value);
        };

        return $walk(self::raw($section));
    }

    public static function save(string $section, array $value): void
    {
        Setting::put(self::key($section), $value);
    }

    public static function reset(string $section): void
    {
        Setting::forget(self::key($section));
    }

    public static function isCustomised(string $section): bool
    {
        return Setting::get(self::key($section)) !== null;
    }

    private static function key(string $section): string
    {
        return 'landing.'.$section;
    }
}
