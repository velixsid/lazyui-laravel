<?php

use Illuminate\Support\Facades\File;

beforeEach(function () {
    $this->originalWebRoutes = File::get(base_path('routes/web.php'));
    $this->cleanupPaths = [];
});

afterEach(function () {
    File::put(base_path('routes/web.php'), $this->originalWebRoutes);

    foreach ($this->cleanupPaths as $path) {
        if (File::isDirectory($path)) {
            File::deleteDirectory($path);
        } elseif (File::exists($path)) {
            File::delete($path);
        }
    }
});

it('generates a crud template with page views and idempotent routes', function () {
    $this->cleanupPaths = [
        app_path('Http/Controllers/SampleWidgetController.php'),
        resource_path('views/sample-widgets'),
    ];

    $this->artisan('lazy:template', [
        'template' => 'crud',
        '--resource' => 'sample-widgets',
        '--model' => 'SampleWidget',
        '--force' => true,
        '--skip-components' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    expect(File::exists(app_path('Http/Controllers/SampleWidgetController.php')))->toBeTrue()
        ->and(File::exists(app_path('Http/Requests/StoreSampleWidgetRequest.php')))->toBeFalse()
        ->and(File::exists(app_path('Http/Requests/UpdateSampleWidgetRequest.php')))->toBeFalse()
        ->and(File::exists(resource_path('views/sample-widgets/index.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-widgets/create.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-widgets/show.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-widgets/edit.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-widgets/_form.blade.php')))->toBeTrue();

    $controller = File::get(app_path('Http/Controllers/SampleWidgetController.php'));
    expect($controller)
        ->toContain('public function index(Request $request): View|JsonResponse')
        ->toContain('if ($request->expectsJson())')
        ->toContain('DataTables::eloquent(SampleWidget::query())->toJson()')
        ->toContain('public function destroy(Request $request): JsonResponse|RedirectResponse')
        ->toContain('$request->validate($this->rules())')
        ->toContain("->with('lazy-toast-success'")
        ->not->toContain("->with('status'")
        ->not->toContain('bulkDestroy')
        ->not->toContain('public function data()');

    $view = File::get(resource_path('views/sample-widgets/index.blade.php'));
    expect($view)
        ->toContain('<x-lazy::datatable')
        ->toContain('<x-slot:header>')
        ->toContain('<x-slot:columns>')
        ->toContain('<x-lazy::datatable.column')
        ->toContain('data-dt-delete="{row.id}"')
        ->toContain('data-dt-delete="{bulk.ids}"')
        ->toContain('<x-slot:footer>')
        ->not->toContain('@push(\'scripts\')');

    $routes = File::get(base_path('routes/web.php'));
    expect($routes)
        ->not->toContain("Route::get('sample-widgets/data'")
        ->toContain("Route::delete('sample-widgets'")
        ->toContain("Route::resource('sample-widgets'");

    // Running again should not duplicate routes
    $this->artisan('lazy:template', [
        'template' => 'crud',
        '--resource' => 'sample-widgets',
        '--model' => 'SampleWidget',
        '--force' => true,
        '--skip-components' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    $routesAfter = File::get(base_path('routes/web.php'));
    expect(substr_count($routesAfter, "Route::resource('sample-widgets'"))->toBe(1);
});

it('generates a panel crud template with create, show, edit, and _form views', function () {
    $this->cleanupPaths = [
        app_path('Http/Controllers/SamplePanel'),
        resource_path('views/sample-panel'),
    ];

    $this->artisan('lazy:template', [
        'template' => 'crud',
        '--resource' => 'sample-orders',
        '--model' => 'SampleOrder',
        '--panel' => 'sample-panel',
        '--force' => true,
        '--skip-components' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    expect(File::exists(app_path('Http/Controllers/SamplePanel/SampleOrderController.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-panel/sample-orders/index.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-panel/sample-orders/create.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-panel/sample-orders/show.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-panel/sample-orders/edit.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-panel/sample-orders/_form.blade.php')))->toBeTrue();

    $controller = File::get(app_path('Http/Controllers/SamplePanel/SampleOrderController.php'));
    expect($controller)
        ->toContain('namespace App\Http\Controllers\SamplePanel;')
        ->toContain('public function create(): View')
        ->toContain('public function show(SampleOrder $sampleOrder): View')
        ->toContain('public function edit(SampleOrder $sampleOrder): View')
        ->toContain('DataTables::eloquent(SampleOrder::query())->toJson()');

    $view = File::get(resource_path('views/sample-panel/sample-orders/index.blade.php'));
    expect($view)
        ->toContain('<x-lazy::datatable.column label="Action"')
        ->toContain('<x-lazy::dropdown')
        ->toContain('data-dt-delete="{row.id}"')
        ->toContain('data-dt-delete="{bulk.ids}"')
        ->not->toContain('@push(\'scripts\')');
});

it('generates a single-page sheet crud template with json show/edit endpoints', function () {
    $this->cleanupPaths = [
        app_path('Http/Controllers/SampleProductController.php'),
        resource_path('views/sample-products'),
    ];

    $this->artisan('lazy:template', [
        'template' => 'crud-single',
        '--resource' => 'sample-products',
        '--model' => 'SampleProduct',
        '--force' => true,
        '--skip-components' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    expect(File::exists(app_path('Http/Controllers/SampleProductController.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-products/index.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-products/create.blade.php')))->toBeFalse()
        ->and(File::exists(resource_path('views/sample-products/edit.blade.php')))->toBeFalse()
        ->and(File::exists(resource_path('views/sample-products/show.blade.php')))->toBeFalse()
        ->and(File::exists(resource_path('views/sample-products/_form.blade.php')))->toBeFalse();

    $controller = File::get(app_path('Http/Controllers/SampleProductController.php'));
    expect($controller)
        ->toContain('public function index(Request $request): View|JsonResponse')
        ->toContain('public function store(Request $request): JsonResponse')
        ->toContain('public function show(SampleProduct $sampleProduct): JsonResponse')
        ->toContain('public function edit(SampleProduct $sampleProduct): JsonResponse')
        ->toContain('public function update(Request $request, SampleProduct $sampleProduct): JsonResponse')
        ->toContain('public function destroy(Request $request): JsonResponse')
        ->not->toContain('public function create(');

    $view = File::get(resource_path('views/sample-products/index.blade.php'));
    expect($view)
        ->toContain('<x-lazy::datatable')
        ->toContain('<x-lazy::sheet id="sample-products-sheet"')
        ->toContain('<x-lazy::sheet id="sample-products-view-sheet"')
        ->toContain('window.LazyForm.get(\'sample-products-form\')')
        ->toContain('data-dt-delete="{row.id}"')
        ->toContain('data-dt-delete="{bulk.ids}"');

    $routes = File::get(base_path('routes/web.php'));
    expect($routes)
        ->toContain("Route::delete('sample-products'")
        ->toContain("->only(['index', 'store', 'show', 'edit', 'update'])");
});

it('generates an auth-split template with pure blade views and idempotent view routes', function () {
    $this->cleanupPaths = [
        resource_path('views/sample-auth'),
    ];

    $this->artisan('lazy:template', [
        'template' => 'auth-split',
        '--resource' => 'sample-auth',
        '--force' => true,
        '--skip-components' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    expect(File::exists(app_path('Http/Controllers/SampleAuthController.php')))->toBeFalse()
        ->and(File::exists(resource_path('views/sample-auth/layout.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth/login.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth/register.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth/forgot-password.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth/reset-password.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth/verify-email.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth/confirm-password.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth/two-factor-challenge.blade.php')))->toBeTrue();

    $loginView = File::get(resource_path('views/sample-auth/login.blade.php'));
    expect($loginView)
        ->toContain("@extends('sample-auth.layout')")
        ->toContain('<x-lazy::form')
        ->toContain('<x-lazy::input')
        ->toContain('<x-lazy::button')
        ->toContain('Login with GitHub');

    $routes = File::get(base_path('routes/web.php'));
    expect($routes)
        ->toContain("Route::view('login', 'sample-auth.login')->name('login')")
        ->toContain("Route::view('register', 'sample-auth.register')->name('register')")
        ->toContain("Route::view('forgot-password', 'sample-auth.forgot-password')->name('password.request')")
        ->toContain("Route::view('reset-password/{token}', 'sample-auth.reset-password')->name('password.reset')")
        ->toContain("Route::view('verify-email', 'sample-auth.verify-email')->name('verification.notice')")
        ->toContain("Route::view('confirm-password', 'sample-auth.confirm-password')->name('password.confirm')")
        ->toContain("Route::view('two-factor-challenge', 'sample-auth.two-factor-challenge')->name('two-factor.login')");

    // Running again should not duplicate routes
    $this->artisan('lazy:template', [
        'template' => 'auth-split',
        '--resource' => 'sample-auth',
        '--force' => true,
        '--skip-components' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    $routesAfter = File::get(base_path('routes/web.php'));
    expect(substr_count($routesAfter, "Route::view('login', 'sample-auth.login')->name('login')"))->toBe(1);
});

it('generates an auth-full template with pure blade views and idempotent view routes', function () {
    $this->cleanupPaths = [
        resource_path('views/sample-auth-full'),
    ];

    $this->artisan('lazy:template', [
        'template' => 'auth-full',
        '--resource' => 'sample-auth-full',
        '--force' => true,
        '--skip-components' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    expect(File::exists(app_path('Http/Controllers/SampleAuthFullController.php')))->toBeFalse()
        ->and(File::exists(resource_path('views/sample-auth-full/layout.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth-full/login.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth-full/register.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth-full/forgot-password.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth-full/reset-password.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth-full/verify-email.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth-full/confirm-password.blade.php')))->toBeTrue()
        ->and(File::exists(resource_path('views/sample-auth-full/two-factor-challenge.blade.php')))->toBeTrue();

    $loginView = File::get(resource_path('views/sample-auth-full/login.blade.php'));
    expect($loginView)
        ->toContain("@extends('sample-auth-full.layout')")
        ->toContain('<x-lazy::form')
        ->toContain('<x-lazy::input')
        ->toContain('shape="pill"')
        ->toContain('Single sign-on (SSO)');

    $routes = File::get(base_path('routes/web.php'));
    expect($routes)
        ->toContain("Route::view('login', 'sample-auth-full.login')->name('login')")
        ->toContain("Route::view('two-factor-challenge', 'sample-auth-full.two-factor-challenge')->name('two-factor.login')");
});

it('publishes all standard laravel error views into resources/views/errors', function () {
    $this->cleanupPaths = [
        resource_path('views/errors'),
    ];

    $this->artisan('lazy:template', [
        'template' => 'errors',
        '--force' => true,
        '--skip-components' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    expect(File::exists(resource_path('views/errors/layout.blade.php')))->toBeTrue();

    foreach (['401', '402', '403', '404', '419', '429', '500', '503'] as $code) {
        $path = resource_path("views/errors/{$code}.blade.php");
        expect(File::exists($path))->toBeTrue();
        expect(File::get($path))->toContain("@extends('errors.layout')");
    }

    expect(File::get(base_path('routes/web.php')))->toBe($this->originalWebRoutes);
});

it('publishes all 19 email views and layout into resources/views/emails or custom resource folder', function () {
    $this->cleanupPaths = [
        resource_path('views/emails'),
        resource_path('views/sample-mail'),
    ];

    $this->artisan('lazy:template', [
        'template' => 'emails',
        '--force' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    expect(File::exists(resource_path('views/emails/layout.blade.php')))->toBeTrue();

    $expectedViews = [
        'auth/verify-email',
        'auth/reset-password',
        'auth/otp',
        'auth/magic-link',
        'auth/welcome',
        'auth/password-changed',
        'auth/login-alert',
        'auth/email-changed',
        'team/invitation',
        'team/role-updated',
        'team/member-removed',
        'billing/invoice-receipt',
        'billing/payment-failed',
        'billing/subscription-status',
        'billing/order-confirmation',
        'broadcast/announcement',
        'broadcast/changelog',
        'broadcast/maintenance',
        'broadcast/re-engagement',
    ];

    foreach ($expectedViews as $viewPath) {
        $fullPath = resource_path("views/emails/{$viewPath}.blade.php");
        expect(File::exists($fullPath))->toBeTrue();
        expect(File::get($fullPath))->toContain("@extends('emails.layout')");
    }

    $this->artisan('lazy:template', [
        'template' => 'emails',
        '--resource' => 'sample-mail',
        '--force' => true,
        '--no-interaction' => true,
    ])->assertSuccessful();

    expect(File::exists(resource_path('views/sample-mail/layout.blade.php')))->toBeTrue();
    expect(File::get(resource_path('views/sample-mail/auth/otp.blade.php')))
        ->toContain("@extends('sample-mail.layout')");

    expect(File::get(base_path('routes/web.php')))->toBe($this->originalWebRoutes);
});

it('rejects invalid template name', function () {
    $this->artisan('lazy:template', [
        'template' => 'unknown-template',
        '--no-interaction' => true,
    ])->assertFailed();
});
