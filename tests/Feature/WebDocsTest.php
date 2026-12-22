<?php

use App\Http\Controllers\Templates\EmailPreviewController;
use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

it('renders the docs index page with all categories', function () {
    $this->get('/docs')
        ->assertOk()
        ->assertSee('Components')
        ->assertSee('Display')
        ->assertSee('Input')
        ->assertSee('Layout')
        ->assertSee('Overlay')
        ->assertSee('External');
});

it('renders all 31 component docs pages with installation, published files, examples, props, and TOC', function () {
    $categories = config('docs.categories', []);
    $checked = 0;

    foreach ($categories as $category => $items) {
        foreach ($items as $slug => $meta) {
            $checked++;

            $this->get("/docs/{$category}/{$slug}")
                ->assertOk()
                ->assertSee($meta['title'])
                ->assertSee('id="installation"', false)
                ->assertSee('Published Files')
                ->assertSee('id="examples"', false)
                ->assertSee('id="props"', false)
                ->assertSee('data-docs-toc', false)
                ->assertSee('On this page');
        }
    }

    expect($checked)->toBe(44);
});

it('displays preset compatibility badges on layout component docs', function () {
    $this->get('/docs/layout/container')
        ->assertOk()
        ->assertSee('Compatible presets:')
        ->assertSee('sidebar-inset')
        ->assertSee('dual-sidebar')
        ->assertSee('topbar');

    $this->get('/docs/layout/nav')
        ->assertOk()
        ->assertSee('Compatible presets:')
        ->assertSee('sidebar-inset')
        ->assertSee('dual-sidebar');
});

it('displays external npm packages on external component docs', function () {
    $this->get('/docs/external/tiptap-document')
        ->assertOk()
        ->assertSee('External NPM Packages')
        ->assertSee('mammoth')
        ->assertSee('docx');

    $this->get('/docs/external/chart')
        ->assertOk()
        ->assertSee('External NPM Packages')
        ->assertSee('apexcharts');
});

it('publishes the LazyUI agent skill via php artisan lazy:skill', function () {
    $target = 'storage/framework/testing-lazy-skill';
    $fullPath = base_path($target);

    File::deleteDirectory($fullPath);

    try {
        $this->artisan('lazy:skill', [
            '--target' => $target,
            '--force' => true,
        ])->assertSuccessful();

        expect(File::isFile("{$fullPath}/SKILL.md"))->toBeTrue();
        expect(File::isFile("{$fullPath}/references/motion.md"))->toBeTrue();
        expect(File::isFile("{$fullPath}/references/components/input/form.md"))->toBeTrue();
    } finally {
        File::deleteDirectory($fullPath);
    }
});

it('renders the core motion utility docs page', function () {
    $this->get('/docs/motion')
        ->assertOk()
        ->assertSee('Motion Utility')
        ->assertSee('window.LazyMotion')
        ->assertSee('data-lazy-motion')
        ->assertSee('data-docs-toc', false);
});

it('renders the installation and cli docs page', function () {
    $this->get('/docs/installation')
        ->assertOk()
        ->assertSee('Installation & CLI Commands', false)
        ->assertSee('lazy:install')
        ->assertSee('lazy:component')
        ->assertSee('lazy:preset')
        ->assertSee('lazy:skill')
        ->assertSee('data-docs-toc', false);
});

it('returns json groups from the command demo endpoint', function () {
    $this->getJson('/docs/demo/command?q=a')
        ->assertOk()
        ->assertJsonStructure(['groups']);
});

it('renders the full-page crud template demos and supports user crud lifecycle', function () {
    $this->get('/templates/crud')
        ->assertOk()
        ->assertSee('Users')
        ->assertSee('users-table');

    $this->get('/templates/crud/create')
        ->assertOk()
        ->assertSee('Create user')
        ->assertSee('data-ajax="true"', false)
        ->assertSee('data-toast="each"', false)
        ->assertSee('novalidate', false);

    $createdId = $this->postJson('/templates/crud', [
        'name' => 'LazyUI Demo User',
        'email' => 'demo-crud-test-1@example.com',
        'role' => 'Engineer',
        'status' => 'active',
        'salary' => 75000,
    ])->assertCreated()
        ->assertJsonPath('data.name', 'LazyUI Demo User')
        ->json('data.id');

    $this->get("/templates/crud/{$createdId}")
        ->assertOk()
        ->assertSee('demo-crud-test-1@example.com');

    $this->get("/templates/crud/{$createdId}/edit")
        ->assertOk()
        ->assertSee('demo-crud-test-1@example.com');

    $this->getJson('/templates/crud?draw=1')
        ->assertOk()
        ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

    $this->putJson("/templates/crud/{$createdId}", [
        'name' => 'LazyUI Demo User Updated',
        'email' => 'demo-crud-test-1@example.com',
        'role' => 'Manager',
        'status' => 'pending',
        'salary' => 90000,
    ])->assertOk()
        ->assertJsonPath('data.name', 'LazyUI Demo User Updated')
        ->assertJsonPath('data.role', 'Manager');

    $this->deleteJson('/templates/crud', [
        'ids' => [$createdId],
    ])->assertOk();

    $bulkOne = $this->postJson('/templates/crud', [
        'name' => 'Bulk Temp A',
        'email' => 'demo-bulk-a@example.com',
        'role' => 'Member',
        'status' => 'active',
        'salary' => 50000,
    ])->assertCreated()->json('data.id');

    $bulkTwo = $this->postJson('/templates/crud', [
        'name' => 'Bulk Temp B',
        'email' => 'demo-bulk-b@example.com',
        'role' => 'Member',
        'status' => 'active',
        'salary' => 52000,
    ])->assertCreated()->json('data.id');

    $this->deleteJson('/templates/crud', ['ids' => [$bulkOne, $bulkTwo]])
        ->assertOk()
        ->assertJsonPath('deleted', 2);

    $redirectResponse = $this->post('/templates/crud', [
        'name' => 'Toast Redirect User',
        'email' => 'demo-crud-toast@example.com',
        'role' => 'Engineer',
        'status' => 'active',
        'salary' => 80000,
        'intent' => 'exit',
    ]);

    $redirectResponse
        ->assertRedirect('/templates/crud')
        ->assertSessionHas('lazy-toast-success', 'User created successfully.');

    $toastUser = User::where('email', 'demo-crud-toast@example.com')->firstOrFail();

    $this->followingRedirects()
        ->put("/templates/crud/{$toastUser->id}", [
            'name' => 'Toast Redirect User Updated',
            'email' => 'demo-crud-toast@example.com',
            'role' => 'Engineer',
            'status' => 'active',
            'salary' => 85000,
            'intent' => 'stay',
        ])
        ->assertOk()
        ->assertSee('data-lazy-toast-flash', false)
        ->assertSee('User updated successfully.');

    $this->deleteJson('/templates/crud', ['ids' => [$toastUser->id]])
        ->assertOk();
});

it('renders the single-page crud template demo and supports full json lifecycle', function () {
    $this->get('/templates/crud-single')
        ->assertOk()
        ->assertSee('users-single-table')
        ->assertSee('users-single-sheet')
        ->assertSee('users-single-view-sheet')
        ->assertSee('data-ajax="true"', false)
        ->assertSee('data-toast="each"', false);

    $createdId = $this->postJson('/templates/crud-single', [
        'name' => 'Single Page User',
        'email' => 'demo-crud-single@example.com',
        'role' => 'Designer',
        'status' => 'active',
        'salary' => 72000,
    ])->assertCreated()
        ->assertJsonPath('data.name', 'Single Page User')
        ->assertJsonMissingPath('redirect')
        ->json('data.id');

    $this->getJson("/templates/crud-single/{$createdId}")
        ->assertOk()
        ->assertJsonPath('data.email', 'demo-crud-single@example.com');

    $this->getJson("/templates/crud-single/{$createdId}/edit")
        ->assertOk()
        ->assertJsonPath('data.role', 'Designer');

    $this->getJson('/templates/crud-single?draw=1')
        ->assertOk()
        ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

    $this->putJson("/templates/crud-single/{$createdId}", [
        'name' => 'Single Page User Updated',
        'email' => 'demo-crud-single@example.com',
        'role' => 'Admin',
        'status' => 'pending',
        'salary' => 95000,
    ])->assertOk()
        ->assertJsonPath('data.name', 'Single Page User Updated')
        ->assertJsonPath('data.status', 'pending')
        ->assertJsonMissingPath('redirect');

    $this->deleteJson('/templates/crud-single', ['ids' => [$createdId]])
        ->assertOk()
        ->assertJsonPath('deleted', 1);
});

it('renders all auth-split template demo views', function () {
    $this->get('/templates/auth-split')
        ->assertRedirect('/templates/auth-split/login');

    $this->get('/templates/auth-split/login')
        ->assertOk()
        ->assertSee('Email')
        ->assertSee('Password')
        ->assertSee('Login with GitHub')
        ->assertSee('/templates/auth-split/register', false)
        ->assertSee('/templates/auth-split/forgot-password', false);

    $this->get('/templates/auth-split/register')
        ->assertOk()
        ->assertSee('Create account')
        ->assertSee('Confirm password')
        ->assertSee('/templates/auth-split/login', false);

    $this->get('/templates/auth-split/forgot-password')
        ->assertOk()
        ->assertSee('Forgot password')
        ->assertSee('Send reset link')
        ->assertSee('/templates/auth-split/login', false);

    $this->get('/templates/auth-split/reset-password/demo-token')
        ->assertOk()
        ->assertSee('Reset password')
        ->assertSee('New password')
        ->assertSee('value="demo-token"', false);

    $this->get('/templates/auth-split/verify-email')
        ->assertOk()
        ->assertSee('Verify your email')
        ->assertSee('Resend verification email');

    $this->get('/templates/auth-split/confirm-password')
        ->assertOk()
        ->assertSee('Confirm your password');

    $this->get('/templates/auth-split/two-factor-challenge')
        ->assertOk()
        ->assertSee('Two-factor authentication')
        ->assertSee('Use a recovery code');
});

it('renders template documentation pages with install commands and demo buttons', function () {
    $this->get('/docs/templates/crud')
        ->assertOk()
        ->assertSee('CRUD (Multi-Page)')
        ->assertSee('php artisan lazy:template crud')
        ->assertSee('Open Live Demo');

    $this->get('/docs/templates/crud-single')
        ->assertOk()
        ->assertSee('CRUD (Single-Page Sheet)')
        ->assertSee('php artisan lazy:template crud-single')
        ->assertSee('Open Live Demo');

    $this->get('/docs/templates/auth-split')
        ->assertOk()
        ->assertSee('Auth (Split Screen)')
        ->assertSee('php artisan lazy:template auth-split')
        ->assertSee('Open Live Demo')
        ->assertSee('2FA Challenge');

    $this->get('/docs/templates/auth-full')
        ->assertOk()
        ->assertSee('Auth (Full Screen)')
        ->assertSee('php artisan lazy:template auth-full')
        ->assertSee('Open Live Demo')
        ->assertSee('2FA Challenge');

    $this->get('/docs/templates/errors')
        ->assertOk()
        ->assertSee('HTTP Error Pages')
        ->assertSee('php artisan lazy:template errors')
        ->assertSee('Open Live Demo')
        ->assertSee('404 Not Found');

    $this->get('/docs/templates/emails')
        ->assertOk()
        ->assertSee('Email Templates')
        ->assertSee('php artisan lazy:template emails')
        ->assertSee('Open Email Previewer')
        ->assertSee('Invoice Receipt');

    $this->get('/docs/templates/unknown-template')
        ->assertNotFound();
});

it('renders all http error template demo views', function () {
    $this->get('/templates/errors')
        ->assertRedirect('/templates/errors/404');

    foreach (['401', '402', '403', '404', '419', '429', '500', '503'] as $code) {
        $this->get("/templates/errors/{$code}")
            ->assertOk()
            ->assertSee($code);
    }
});

it('renders all auth-full template demo views', function () {
    $this->get('/templates/auth-full')
        ->assertRedirect('/templates/auth-full/login');

    $this->get('/templates/auth-full/login')
        ->assertOk()
        ->assertSee('Welcome back!')
        ->assertSee('Sign in')
        ->assertSee('Single sign-on (SSO)')
        ->assertSee('/templates/auth-full/register', false)
        ->assertSee('/templates/auth-full/forgot-password', false);

    $this->get('/templates/auth-full/register')
        ->assertOk()
        ->assertSee('Create your account')
        ->assertSee('Confirm password')
        ->assertSee('/templates/auth-full/login', false);

    $this->get('/templates/auth-full/forgot-password')
        ->assertOk()
        ->assertSee('Forgot password')
        ->assertSee('Send reset link')
        ->assertSee('/templates/auth-full/login', false);

    $this->get('/templates/auth-full/reset-password/demo-token')
        ->assertOk()
        ->assertSee('Reset your password')
        ->assertSee('value="demo-token"', false);

    $this->get('/templates/auth-full/verify-email')
        ->assertOk()
        ->assertSee('Verify your email')
        ->assertSee('Resend verification email');

    $this->get('/templates/auth-full/confirm-password')
        ->assertOk()
        ->assertSee('Confirm your password');

    $this->get('/templates/auth-full/two-factor-challenge')
        ->assertOk()
        ->assertSee('Two-factor authentication')
        ->assertSee('Use a recovery code');
});

it('renders all 19 email template previews and raw html endpoints', function () {
    $this->get('/templates/emails')
        ->assertRedirect('/templates/emails/auth/verify-email');

    foreach (EmailPreviewController::catalog() as $category => $group) {
        foreach ($group['items'] as $slug => $meta) {
            $this->get("/templates/emails/{$category}/{$slug}")
                ->assertOk()
                ->assertSee($meta['label'])
                ->assertSee("emails.{$category}.{$slug}");

            $this->get("/templates/emails/{$category}/{$slug}/raw")
                ->assertOk()
                ->assertSee('<!DOCTYPE html>', false)
                ->assertSee('role="presentation"', false);
        }
    }

    $this->get('/templates/emails/auth/non-existent')->assertNotFound();
    $this->get('/templates/emails/auth/non-existent/raw')->assertNotFound();
});

it('renders avatar-upload component across standard, presign, livewire, and compact modes', function () {
    $standardHtml = Blade::render(
        '<x-lazy::avatar-upload name="avatar" src="https://example.com/a.jpg" name-fallback="Nadia Putri" />'
    );

    expect($standardHtml)
        ->toContain('data-lazy-avatar-upload')
        ->toContain('name="avatar"')
        ->toContain('name="remove_avatar"')
        ->toContain('NP')
        ->toContain('https://example.com/a.jpg');

    $presignHtml = Blade::render(
        '<x-lazy::avatar-upload name="avatar_key" presign-url="/api/presign" shape="square" variant="compact" />'
    );

    expect($presignHtml)
        ->toContain('data-presign-url="/api/presign"')
        ->toContain('type="hidden"')
        ->toContain('data-lazy-avatar-hidden')
        ->toContain('name="avatar_key"')
        ->not->toContain('name="remove_avatar_key"');

    $livewireHtml = Blade::render(
        '<x-lazy::avatar-upload wire:model="photo" name-fallback="Ilham" />'
    );

    expect($livewireHtml)
        ->toContain('data-wire-model="photo"')
        ->toContain('IL');

    $presignResponse = $this->postJson('/docs/demo/presign', [
        'filename' => 'profile.png',
        'content_type' => 'image/png',
        'size' => 24576,
    ])->assertOk()
        ->assertJsonStructure(['url', 'key', 'headers' => ['X-CSRF-TOKEN']]);

    $this->putJson($presignResponse->json('url'))
        ->assertOk()
        ->assertJsonPath('uploaded', true);
});

it('renders the sidebar-compact preset demo with full-width topbar and slim sidebar', function () {
    $this->get('/presets/sidebar-compact')
        ->assertOk()
        ->assertSee('id="lazy-compact-sidebar"', false)
        ->assertSee('lazy-compact-header', false)
        ->assertSee('Sidebar Compact')
        ->assertSee('php artisan lazy:preset admin --preset=sidebar-compact');
});
