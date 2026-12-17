<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use App\Support\DocsInspector;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use LazyUI\Support\Tiptap;
use Yajra\DataTables\Facades\DataTables;

class DocsController extends Controller
{
    public function index(): View
    {
        $navigation = $this->navigation();

        return view('docs.index', [
            'navigation' => $navigation,
        ]);
    }

    public function installation(): View
    {
        return view('docs.installation', [
            'navigation' => $this->navigation(),
        ]);
    }

    public function motion(): View
    {
        return view('docs.motion', [
            'navigation' => $this->navigation(),
        ]);
    }

    public function template(string $slug): View
    {
        $templates = $this->templateCatalog();
        $template = $templates[$slug] ?? null;

        abort_unless(is_array($template), 404);

        return view('docs.template', [
            'navigation' => $this->navigation(),
            'slug' => $slug,
            'template' => $template,
        ]);
    }

    public function show(string $category, string $slug): View
    {
        $entry = config("docs.categories.{$category}.{$slug}");

        abort_unless(is_array($entry), 404);

        $spec = DocsInspector::spec($slug);
        $installComponent = DocsInspector::installComponent($slug);
        $publishedFiles = DocsInspector::publishedFiles($slug, $spec['file_notes']);
        $npmPackages = DocsInspector::npmDependencies($slug);

        return view('docs.show', [
            'navigation' => $this->navigation(),
            'doc' => [
                'title' => $entry['title'] ?? Str::title(str_replace('-', ' ', $slug)),
                'description' => $entry['description'] ?? '',
                'category' => Str::title($category),
                'slug' => $slug,
                'component' => $entry['component'] ?? null,
            ],
            'installComponent' => $installComponent,
            'publishedFiles' => $publishedFiles,
            'npmPackages' => $npmPackages,
            'spec' => $spec,
        ]);
    }

    /**
     * Build navigation grouped by category from config/docs.php.
     *
     * @return array<string, list<array{title: string, description: string, category: string, slug: string, component: ?string, url: string}>>
     */
    protected function navigation(): array
    {
        $categories = config('docs.categories', []);
        $grouped = [];

        foreach ($categories as $category => $entries) {
            $items = [];

            foreach ($entries as $slug => $entry) {
                $items[] = [
                    'title' => $entry['title'] ?? Str::title(str_replace('-', ' ', $slug)),
                    'description' => $entry['description'] ?? '',
                    'category' => $category,
                    'slug' => $slug,
                    'component' => $entry['component'] ?? null,
                    'url' => route('docs.show', ['category' => $category, 'slug' => $slug]),
                ];
            }

            $grouped[$category] = $items;
        }

        return $grouped;
    }

    /**
     * Metadata catalog for template documentation pages (/docs/templates/{slug}).
     *
     * @return array<string, array<string, mixed>>
     */
    protected function templateCatalog(): array
    {
        return [
            'crud' => [
                'title' => 'CRUD (Multi-Page)',
                'badge' => 'Multi-Page',
                'description' => 'Ready-to-use CRUD pages with a searchable DataTable and separate Create, Detail, and Edit pages.',
                'demo_url' => route('templates.crud.index'),
                'demo_label' => 'Open Live Demo',
                'demo_links' => [
                    ['label' => 'Table List (Index)', 'url' => route('templates.crud.index')],
                    ['label' => 'Create Page', 'url' => route('templates.crud.create')],
                ],
                'quick_command' => 'php artisan lazy:template crud',
                'flags_command' => 'php artisan lazy:template crud --resource=products --model=Product --panel=admin --no-interaction',
                'preview_url' => '/admin/products',
                'requires' => ['alert', 'badge', 'breadcrumb', 'button', 'card', 'datatable', 'dropdown', 'form', 'input', 'layout', 'toast'],
                'steps' => [
                    [
                        'title' => '1. Run the command',
                        'body' => 'Pick a URL name (--resource) and Eloquent model (--model). Add --panel=admin if you already installed a LazyUI preset like sidebar-inset or topbar.',
                    ],
                    [
                        'title' => '2. Check your layout',
                        'body' => 'With --panel=admin, views automatically use admin.layouts.app. Using your own layout? Pass --layout=layouts.app instead.',
                    ],
                    [
                        'title' => '3. Open in browser',
                        'body' => 'Routes and controller are wired automatically. Visit /admin/products (or /products without a panel) to start creating and editing records.',
                    ],
                ],
                'includes' => [
                    ['name' => 'Controller', 'path' => 'app/Http/Controllers/Admin/ProductController.php', 'note' => 'Handles table data, validation, create, update, and single/bulk delete.'],
                    ['name' => '5 Blade Views', 'path' => 'resources/views/admin/products/', 'note' => 'index, create, show, edit, and a shared _form partial.'],
                    ['name' => 'Routes', 'path' => 'routes/admin.php', 'note' => 'Automatically adds all CRUD routes (or routes/web.php if no panel).'],
                ],
                'tips' => 'If your Product model and database table already exist, LazyUI reads the table columns and builds the form inputs and validation rules for you automatically.',
            ],
            'crud-single' => [
                'title' => 'CRUD (Single-Page Sheet)',
                'badge' => 'Single-Page',
                'description' => 'Everything on one page: a DataTable with slide-over Sheets for creating, viewing, and editing records without reloading the page.',
                'demo_url' => route('templates.crud-single.index'),
                'demo_label' => 'Open Live Demo',
                'demo_links' => [
                    ['label' => 'Single-Page Demo', 'url' => route('templates.crud-single.index')],
                ],
                'quick_command' => 'php artisan lazy:template crud-single',
                'flags_command' => 'php artisan lazy:template crud-single --resource=products --model=Product --panel=admin --no-interaction',
                'preview_url' => '/admin/products',
                'requires' => ['alert', 'badge', 'button', 'datatable', 'dropdown', 'form', 'input', 'layout', 'sheet', 'toast'],
                'steps' => [
                    [
                        'title' => '1. Run the command',
                        'body' => 'Generate the single-page CRUD into your panel (--panel=admin) or root app (omit --panel).',
                    ],
                    [
                        'title' => '2. Check your layout',
                        'body' => 'The generated index.blade.php extends your panel layout (admin.layouts.app) or the layout you pass via --layout=...',
                    ],
                    [
                        'title' => '3. Open in browser',
                        'body' => 'Visit /admin/products. Clicking New, View, or Edit opens a slide-over Sheet and refreshes the table automatically after saving.',
                    ],
                ],
                'includes' => [
                    ['name' => 'JSON Controller', 'path' => 'app/Http/Controllers/Admin/ProductController.php', 'note' => 'Serves the page, DataTable JSON, and JSON endpoints for Create, Show, Edit, Update, and Delete.'],
                    ['name' => '1 Blade View', 'path' => 'resources/views/admin/products/index.blade.php', 'note' => 'Contains the DataTable, Create/Edit Sheet form, and Detail Sheet.'],
                    ['name' => 'Routes', 'path' => 'routes/admin.php', 'note' => 'Automatically registers index, store, show, edit, update, and delete routes.'],
                ],
                'tips' => 'Best choice when you want fast back-office data entry without jumping between separate Create and Edit pages.',
            ],
            'auth-split' => [
                'title' => 'Auth (Split Screen)',
                'badge' => 'Standalone Views',
                'description' => 'Complete monochrome authentication screens (Login, Register, Forgot/Reset Password, Email Verification, Confirm Password, and 2FA OTP) with an animated pixel-space panel.',
                'demo_url' => route('templates.auth-split.login'),
                'demo_label' => 'Open Live Demo',
                'demo_links' => [
                    ['label' => 'Login', 'url' => route('templates.auth-split.login')],
                    ['label' => 'Register', 'url' => route('templates.auth-split.register')],
                    ['label' => 'Forgot Password', 'url' => route('templates.auth-split.password.request')],
                    ['label' => 'Reset Password', 'url' => route('templates.auth-split.password.reset', ['token' => 'demo-token'])],
                    ['label' => 'Verify Email', 'url' => route('templates.auth-split.verification.notice')],
                    ['label' => 'Confirm Password', 'url' => route('templates.auth-split.password.confirm')],
                    ['label' => '2FA Challenge', 'url' => route('templates.auth-split.two-factor.login')],
                ],
                'quick_command' => 'php artisan lazy:template auth-split',
                'flags_command' => 'php artisan lazy:template auth-split --resource=auth --no-interaction',
                'preview_url' => '/auth/login',
                'requires' => ['alert', 'button', 'checkbox', 'form', 'input', 'otp-input', 'toast'],
                'steps' => [
                    [
                        'title' => '1. Run the command',
                        'body' => 'This template does not need a model or existing layout — it creates its own standalone split-screen guest layout.',
                    ],
                    [
                        'title' => '2. Preview the pages',
                        'body' => 'Open /auth/login, /auth/register, or /auth/two-factor-challenge right away. Routes are added automatically using Route::view().',
                    ],
                    [
                        'title' => '3. Connect your auth backend',
                        'body' => 'No controller is generated. Update each form\'s action="..." attribute to point to Laravel Fortify, Breeze, or your own POST routes.',
                    ],
                ],
                'includes' => [
                    ['name' => 'Split Guest Layout', 'path' => 'resources/views/auth/layout.blade.php', 'note' => '2-column layout with form on the left, theme toggle, and persistent animated pixel canvas on the right.'],
                    ['name' => '7 Auth Views', 'path' => 'resources/views/auth/', 'note' => 'login, register, forgot-password, reset-password, verify-email, confirm-password, and two-factor-challenge.'],
                    ['name' => 'View Routes', 'path' => 'routes/web.php', 'note' => 'Registers clean GET routes for all 7 auth pages.'],
                ],
                'tips' => 'Switching between Login, Register, and Forgot Password uses wire:navigate with @persist, so the right-side pixel animation keeps running smoothly without reloading.',
            ],
            'auth-full' => [
                'title' => 'Auth (Full Screen)',
                'badge' => 'Standalone Views',
                'description' => 'Centered full-screen monochrome authentication views (Login, Register, Forgot/Reset Password, Email Verification, Confirm Password, and 2FA OTP) with ambient corner glows, pill buttons, and Route::view() routes.',
                'demo_url' => route('templates.auth-full.login'),
                'demo_label' => 'Open Live Demo',
                'demo_links' => [
                    ['label' => 'Login', 'url' => route('templates.auth-full.login')],
                    ['label' => 'Register', 'url' => route('templates.auth-full.register')],
                    ['label' => 'Forgot Password', 'url' => route('templates.auth-full.password.request')],
                    ['label' => 'Reset Password', 'url' => route('templates.auth-full.password.reset', ['token' => 'demo-token'])],
                    ['label' => 'Verify Email', 'url' => route('templates.auth-full.verification.notice')],
                    ['label' => 'Confirm Password', 'url' => route('templates.auth-full.password.confirm')],
                    ['label' => '2FA Challenge', 'url' => route('templates.auth-full.two-factor.login')],
                ],
                'quick_command' => 'php artisan lazy:template auth-full',
                'flags_command' => 'php artisan lazy:template auth-full --resource=auth --no-interaction',
                'standalone_command' => 'php artisan lazy:template auth-full --resource=auth',
                'custom_layout_command' => 'php artisan lazy:template auth-full --resource=auth --panel=admin',
                'preview_url' => '/auth/login',
                'requires' => ['alert', 'button', 'checkbox', 'form', 'input', 'otp-input', 'toast'],
                'steps' => [
                    [
                        'title' => '1. Run the command',
                        'body' => 'This template creates its own full-viewport guest layout with ambient monochrome corner glows — no model or existing layout required.',
                    ],
                    [
                        'title' => '2. Preview the pages',
                        'body' => 'Open /auth/login, /auth/register, or /auth/two-factor-challenge right away. All 7 GET routes are added automatically via Route::view().',
                    ],
                    [
                        'title' => '3. Connect your auth backend',
                        'body' => 'No controller is generated. Update each form\'s action="..." attribute to point to Laravel Fortify, Breeze, or your own POST routes.',
                    ],
                ],
                'includes' => [
                    ['name' => 'Full Guest Layout', 'path' => 'resources/views/auth/layout.blade.php', 'note' => 'Centered full-screen layout with top-left Back button, theme toggle, ambient glows, and <x-lazy::toast />.'],
                    ['name' => '7 Auth Views', 'path' => 'resources/views/auth/', 'note' => 'login, register, forgot-password, reset-password, verify-email, confirm-password, and two-factor-challenge.'],
                    ['name' => 'View Routes', 'path' => 'routes/web.php', 'note' => 'Registers clean GET routes for all 7 auth pages.'],
                ],
                'tips' => 'Ideal when you want a focused, distraction-free login experience with pill-shaped primary actions and subtle ambient depth.',
            ],
            'errors' => [
                'title' => 'HTTP Error Pages',
                'badge' => 'Laravel Errors',
                'description' => 'Complete set of monochrome HTTP error pages (401, 402, 403, 404, 419, 429, 500, 503) installed directly into Laravel\'s standard resources/views/errors/ folder.',
                'demo_url' => route('templates.errors.show', '404'),
                'demo_label' => 'Open Live Demo',
                'demo_links' => [
                    ['label' => '401 Unauthorized', 'url' => route('templates.errors.show', '401')],
                    ['label' => '402 Payment', 'url' => route('templates.errors.show', '402')],
                    ['label' => '403 Forbidden', 'url' => route('templates.errors.show', '403')],
                    ['label' => '404 Not Found', 'url' => route('templates.errors.show', '404')],
                    ['label' => '419 Expired', 'url' => route('templates.errors.show', '419')],
                    ['label' => '429 Rate Limit', 'url' => route('templates.errors.show', '429')],
                    ['label' => '500 Server Error', 'url' => route('templates.errors.show', '500')],
                    ['label' => '503 Maintenance', 'url' => route('templates.errors.show', '503')],
                ],
                'quick_command' => 'php artisan lazy:template errors',
                'flags_command' => 'php artisan lazy:template errors --force --no-interaction',
                'standalone_command' => 'php artisan lazy:template errors',
                'custom_layout_command' => 'php artisan lazy:template errors',
                'preview_url' => '/templates/errors/404',
                'requires' => ['button'],
                'steps' => [
                    [
                        'title' => '1. Run the command',
                        'body' => 'No resource, model, or panel needed. LazyUI asks once if you want to replace any existing files in resources/views/errors/.',
                    ],
                    [
                        'title' => '2. Automatic Laravel resolution',
                        'body' => 'Laravel automatically renders resources/views/errors/{status}.blade.php whenever an abort(404), 403, 419 CSRF, or 503 maintenance error occurs.',
                    ],
                    [
                        'title' => '3. Customize freely',
                        'body' => 'Edit resources/views/errors/layout.blade.php to tweak branding or buttons, while 403 and 503 automatically preserve custom $exception->getMessage() text.',
                    ],
                ],
                'includes' => [
                    ['name' => 'Error Layout', 'path' => 'resources/views/errors/layout.blade.php', 'note' => 'Standalone monochrome error shell with dot-grid backdrop, theme toggle, and action buttons.'],
                    ['name' => '8 HTTP Error Views', 'path' => 'resources/views/errors/{401..503}.blade.php', 'note' => '401, 402, 403, 404, 419 (Refresh), 429, 500 (Try again), and 503 (Maintenance).'],
                ],
                'tips' => 'No routes or controllers are added — Laravel discovers views in resources/views/errors/ automatically, including during php artisan down.',
            ],
            'emails' => [
                'title' => 'Email Templates',
                'badge' => '19 Blade Views',
                'description' => '19 plug-and-play monochrome Blade email templates + shared base layout covering Auth & Security (8), Team (3), Billing (4), and Broadcast (4) — email-client-safe HTML tables with inline CSS, dark mode, and ready-to-use placeholder variables.',
                'demo_url' => route('templates.emails.show', ['category' => 'auth', 'slug' => 'verify-email']),
                'demo_label' => 'Open Email Previewer',
                'demo_links' => [
                    ['label' => 'Verify Email', 'url' => route('templates.emails.show', ['category' => 'auth', 'slug' => 'verify-email'])],
                    ['label' => 'Reset Password', 'url' => route('templates.emails.show', ['category' => 'auth', 'slug' => 'reset-password'])],
                    ['label' => 'OTP / 2FA Code', 'url' => route('templates.emails.show', ['category' => 'auth', 'slug' => 'otp'])],
                    ['label' => 'Magic Link', 'url' => route('templates.emails.show', ['category' => 'auth', 'slug' => 'magic-link'])],
                    ['label' => 'Welcome', 'url' => route('templates.emails.show', ['category' => 'auth', 'slug' => 'welcome'])],
                    ['label' => 'Team Invite', 'url' => route('templates.emails.show', ['category' => 'team', 'slug' => 'invitation'])],
                    ['label' => 'Invoice Receipt', 'url' => route('templates.emails.show', ['category' => 'billing', 'slug' => 'invoice-receipt'])],
                    ['label' => 'Payment Failed', 'url' => route('templates.emails.show', ['category' => 'billing', 'slug' => 'payment-failed'])],
                    ['label' => 'Announcement', 'url' => route('templates.emails.show', ['category' => 'broadcast', 'slug' => 'announcement'])],
                    ['label' => 'Changelog', 'url' => route('templates.emails.show', ['category' => 'broadcast', 'slug' => 'changelog'])],
                ],
                'quick_command' => 'php artisan lazy:template emails',
                'flags_command' => 'php artisan lazy:template emails --resource=emails --force --no-interaction',
                'standalone_command' => 'php artisan lazy:template emails',
                'custom_layout_command' => 'php artisan lazy:template emails --resource=mail',
                'preview_url' => '/templates/emails/auth/verify-email',
                'requires' => [],
                'steps' => [
                    [
                        'title' => '1. Publish the email views',
                        'body' => 'Run php artisan lazy:template emails. All 19 templates + layout.blade.php are installed into resources/views/emails/ with zero frontend dependencies.',
                    ],
                    [
                        'title' => '2. Pass variables from Mailable or Notification',
                        'body' => 'Use view: \'emails.auth.otp\' (or any other template) and pass data via with: [...]. Every placeholder has a safe default so you never have to edit HTML.',
                    ],
                    [
                        'title' => '3. Brand once in layout.blade.php',
                        'body' => 'App name, URL, and support email auto-resolve from Laravel config, or pass $logoUrl, $companyAddress, and $unsubscribeUrl per message.',
                    ],
                ],
                'includes' => [
                    ['name' => 'Shared Email Layout', 'path' => 'resources/views/emails/layout.blade.php', 'note' => 'Email-client-safe 560px table layout, preheader, monogram/logo header, progressive dark mode, and footer.'],
                    ['name' => 'Auth & Security (8)', 'path' => 'resources/views/emails/auth/*.blade.php', 'note' => 'verify-email, reset-password, otp, magic-link, welcome, password-changed, login-alert, email-changed.'],
                    ['name' => 'Team & Workspace (3)', 'path' => 'resources/views/emails/team/*.blade.php', 'note' => 'invitation, role-updated, member-removed.'],
                    ['name' => 'Billing & Transactional (4)', 'path' => 'resources/views/emails/billing/*.blade.php', 'note' => 'invoice-receipt, payment-failed, subscription-status, order-confirmation.'],
                    ['name' => 'Broadcast & Product (4)', 'path' => 'resources/views/emails/broadcast/*.blade.php', 'note' => 'announcement, changelog, maintenance, re-engagement.'],
                ],
                'tips' => 'All templates use inline CSS and HTML tables so they render reliably across Gmail, Outlook, Apple Mail, and Yahoo — no Vite or Tailwind build step required.',
            ],
        ];
    }

    /**
     * Server-side Yajra DataTables endpoint backed by 1,500 seeded users.
     */
    public function datatableDemo(Request $request): JsonResponse
    {
        $query = User::query()
            ->leftJoin('departments', 'departments.id', '=', 'users.department_id')
            ->select([
                'users.id',
                'users.name',
                'users.email',
                'users.salary',
                'users.joined_at',
                'users.created_at',
                'departments.name as department_name',
            ]);

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request): void {
                $filters = $request->input('filters', []);
                if (! is_array($filters)) {
                    return;
                }

                $joinedFrom = $filters['joined']['start'] ?? $filters['joined_from'] ?? null;
                $joinedTo = $filters['joined']['end'] ?? $filters['joined_to'] ?? null;

                $q->when($filters['department_id'] ?? null, fn ($builder, $deptId) => $builder->where('users.department_id', (int) $deptId))
                    ->when($filters['role'] ?? null, fn ($builder, $role) => $builder->where('users.role', (string) $role))
                    ->when($filters['status'] ?? null, fn ($builder, $status) => $builder->where('users.status', (string) $status))
                    ->when(! empty($filters['active_only']), fn ($builder) => $builder->where('users.status', 'active'))
                    ->when($filters['salary_min'] ?? null, fn ($builder, $min) => $builder->where('users.salary', '>=', (int) $min))
                    ->when($filters['salary_max'] ?? null, fn ($builder, $max) => $builder->where('users.salary', '<=', (int) $max))
                    ->when($joinedFrom, fn ($builder, $from) => $builder->whereDate('users.joined_at', '>=', (string) $from))
                    ->when($joinedTo, fn ($builder, $to) => $builder->whereDate('users.joined_at', '<=', (string) $to));
            }, true)
            ->filterColumn('department_name', function ($q, string $keyword): void {
                $q->where('departments.name', 'like', "%{$keyword}%");
            })
            ->orderColumn('department_name', function ($q, string $order): void {
                $q->orderBy('departments.name', $order);
            })
            ->addColumn('action', fn (User $user): string => view('docs.partials.datatable-actions', ['user' => $user])->render())
            ->rawColumns(['action'])
            ->toJson();
    }

    /**
     * Demo image upload endpoint for the Tiptap Rich Editor preview.
     */
    public function tiptapUploadDemo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ]);

        $path = $validated['image']->store('tiptap-demo', 'public');

        return response()->json([
            'url' => '/storage/'.ltrim($path, '/'),
        ]);
    }

    /**
     * Demo AI Assistant endpoint for the Tiptap Rich Editor preview.
     */
    public function tiptapAiDemo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:1000'],
            'scope' => ['nullable', 'in:selection,document,insert'],
            'content' => ['nullable', 'string', 'max:20000'],
            'tools' => ['nullable', 'array'],
            'tools.*' => ['string'],
        ]);

        $tools = $validated['tools'] ?? Tiptap::PRESETS['standard'];
        $prompt = trim($validated['prompt']);
        $contentHtml = trim((string) ($validated['content'] ?? ''));
        $plainText = trim(strip_tags($contentHtml));
        $lower = strtolower($prompt);

        usleep(450000);

        if ($lower === 'proofread' || $lower === 'fix grammar') {
            $base = $plainText !== ''
                ? ucfirst(preg_replace('/\s+/', ' ', $plainText) ?? $plainText)
                : 'This paragraph has been reviewed for spelling, grammar, and punctuation.';
            $base = preg_replace('/\bhai\b/i', 'Hi', $base) ?? $base;
            if (! str_ends_with($base, '.') && ! str_ends_with($base, '!') && ! str_ends_with($base, '?')) {
                $base .= '.';
            }
            $html = '<p>'.e($base).'</p>';
        } elseif ($lower === 'improve writing') {
            $base = $plainText !== ''
                ? ucfirst(rtrim($plainText, '.')).' — crafted with clear, concise phrasing.'
                : 'LazyUI Tiptap delivers a clean, extensible editing experience with strict server-side sanitization.';
            $html = '<p>'.e($base).'</p>';
        } elseif ($lower === 'make shorter') {
            $words = preg_split('/\s+/', $plainText !== '' ? $plainText : 'LazyUI Tiptap simplifies rich-text editing in Laravel with PHP-controlled tools and built-in sanitization.') ?: [];
            $short = implode(' ', array_slice($words, 0, max(3, (int) ceil(count($words) / 2))));
            $html = '<p>'.e(rtrim($short, '.,;')).'.</p>';
        } elseif ($lower === 'make longer') {
            $existing = $contentHtml !== ''
                ? $contentHtml
                : '<p>LazyUI Tiptap pairs a distraction-free Simple Editor toolbar with PHP-controlled extensions.</p>';
            $html = $existing.'<p>It also includes an inline AI Assistant dock with word-level diff review and strict server-side HTML sanitization.</p>';
        } elseif ($lower === 'summarize') {
            $html = '<h3>Summary</h3><ul><li><p>PHP-driven tool presets and allowlists.</p></li><li><p>Floating bottom AI dock with inline Accept / Reject diff review.</p></li><li><p>Automatic HTML sanitization via <code>Tiptap::sanitize()</code>.</p></li></ul>';
        } elseif ($plainText !== '' && preg_match('/^(?:ubah|ganti|replace)\s+["\']?(.+?)["\']?\s+(?:jadi|menjadi|with|to)\s+["\']?(.+?)["\']?$/i', $prompt, $matches)) {
            $updated = preg_replace('/'.preg_quote($matches[1], '/').'/i', $matches[2], $plainText, 1) ?? $plainText;
            $html = '<p>'.e($updated).'</p>';
        } else {
            $html = ($contentHtml !== '' ? $contentHtml : '')
                .'<p><strong>AI Draft</strong> (<em>'.e($prompt).'</em>): Connect <code>ai-url</code> to your Laravel AI SDK <code>agent()</code> endpoint in production.</p>';
        }

        return response()->json([
            'html' => Tiptap::sanitize($html, tools: $tools),
        ]);
    }

    /**
     * Demo endpoint for <x-lazy::form ajax> preview (returns real JSON & 422 validation).
     */
    public function formDemo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'slug' => ['required', 'string', 'min:3', 'max:120'],
            'summary' => ['nullable', 'string', 'max:500'],
            'intent' => ['nullable', 'in:stay,exit'],
        ]);

        $intent = $validated['intent'] ?? 'exit';

        return response()->json([
            'message' => $intent === 'stay'
                ? 'Draft saved! Staying on the editor.'
                : 'Article saved! Ready to redirect.',
            'intent' => $intent,
            'data' => [
                'title' => $validated['title'],
                'slug' => $validated['slug'],
            ],
            'saved_at' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Async / SSR search endpoint for <x-lazy::command src="..."> preview.
     */
    public function commandDemo(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        $scopes = array_filter(explode(',', (string) $request->query('scope', '')));

        $groups = [];

        if ($scopes === [] || in_array('users', $scopes, true)) {
            $users = User::query()
                ->leftJoin('departments', 'departments.id', '=', 'users.department_id')
                ->when($query !== '', function ($q) use ($query): void {
                    $q->where(function ($sub) use ($query): void {
                        $sub->where('users.name', 'like', "%{$query}%")
                            ->orWhere('users.email', 'like', "%{$query}%")
                            ->orWhere('departments.name', 'like', "%{$query}%");
                    });
                })
                ->orderBy('users.name')
                ->limit(6)
                ->get(['users.id', 'users.name', 'users.email', 'departments.name as department_name']);

            if ($users->isNotEmpty()) {
                $groups[] = [
                    'label' => 'Users',
                    'items' => $users->map(fn ($user): array => [
                        'value' => "user:{$user->id}",
                        'scope' => 'users',
                        'title' => $user->name,
                        'subtitle' => $user->email,
                        'meta' => $user->department_name ?: 'Member',
                    ])->all(),
                ];
            }
        }

        if ($scopes === [] || in_array('departments', $scopes, true)) {
            $departments = Department::query()
                ->withCount('users')
                ->when($query !== '', fn ($q) => $q->where('name', 'like', "%{$query}%"))
                ->orderBy('name')
                ->limit(4)
                ->get(['id', 'name']);

            if ($departments->isNotEmpty()) {
                $groups[] = [
                    'label' => 'Departments',
                    'items' => $departments->map(fn (Department $dept): array => [
                        'value' => "dept:{$dept->id}",
                        'scope' => 'departments',
                        'title' => $dept->name,
                        'subtitle' => 'Department',
                        'meta' => "{$dept->users_count} members",
                    ])->all(),
                ];
            }
        }

        return response()->json([
            'groups' => $groups,
        ]);
    }

    /**
     * Demo endpoint for Mode 1 (Standard HTML Form) — redirects back with flash status.
     */
    public function formStandardDemo(Request $request): RedirectResponse
    {
        return back()
            ->with('docs_form_standard_status', 'Standard HTML form submitted & page reloaded at '.now()->format('H:i:s').' (HTTP '.$request->method().' via @method spoofing).')
            ->with('lazy-toast-success', 'Standard HTML form submitted & reloaded!');
    }

    /**
     * Simulated S3/R2 presign endpoint for interactive docs demos.
     */
    public function presignDemo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'filename' => ['required', 'string', 'max:255'],
            'content_type' => ['required', 'string', 'max:120'],
            'size' => ['required', 'integer', 'min:1', 'max:5242880'],
        ]);

        $ext = strtolower(pathinfo($validated['filename'], PATHINFO_EXTENSION) ?: 'png');
        $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?: 'png';
        $token = (string) Str::uuid();
        $key = 'avatars/'.now()->format('Y/m')."/{$token}.{$ext}";

        if (! app()->runningUnitTests()) {
            usleep(250000);
        }

        return response()->json([
            'url' => route('docs.demo.presign.put', ['token' => $token]),
            'key' => $key,
            'headers' => [
                'X-CSRF-TOKEN' => $request->session()->token(),
            ],
        ]);
    }

    /**
     * Simulated direct PUT receiver for interactive presigned upload demos.
     */
    public function presignPutDemo(string $token): JsonResponse
    {
        if (! app()->runningUnitTests()) {
            usleep(850000);
        }

        return response()->json([
            'uploaded' => true,
            'token' => $token,
        ]);
    }
}
