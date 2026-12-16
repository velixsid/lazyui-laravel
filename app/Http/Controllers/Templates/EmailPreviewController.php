<?php

namespace App\Http\Controllers\Templates;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class EmailPreviewController extends Controller
{
    /**
     * Render the interactive email client preview shell.
     */
    public function show(string $category, string $slug): View
    {
        $catalog = self::catalog();
        abort_unless(isset($catalog[$category]['items'][$slug]), 404);

        $current = $catalog[$category]['items'][$slug];
        $viewName = "emails.{$category}.{$slug}";

        return view('templates.emails.preview', [
            'catalog' => $catalog,
            'category' => $category,
            'categoryLabel' => $catalog[$category]['label'],
            'slug' => $slug,
            'current' => $current,
            'rawUrl' => route('templates.emails.raw', ['category' => $category, 'slug' => $slug]),
            'usageCode' => $this->buildUsageSnippet($viewName, $current['subject'], $current['sample']),
        ]);
    }

    /**
     * Render the raw email-client-safe HTML view directly.
     */
    public function raw(string $category, string $slug): View
    {
        $catalog = self::catalog();
        abort_unless(isset($catalog[$category]['items'][$slug]), 404);

        $current = $catalog[$category]['items'][$slug];

        return view("templates.emails.{$category}.{$slug}", array_merge([
            'appName' => 'LazyUI',
            'appUrl' => url('/'),
            'supportEmail' => 'support@lazyui.velixs.com',
            'companyAddress' => 'Velixs Studio · Jakarta, Indonesia',
        ], $current['sample']));
    }

    /**
     * @return array<string, array{label: string, items: array<string, array{label: string, subject: string, from: string, to: string, description: string, sample: array<string, mixed>}>}>
     */
    public static function catalog(): array
    {
        return [
            'auth' => [
                'label' => 'Auth & Security',
                'items' => [
                    'verify-email' => [
                        'label' => 'Verify Email',
                        'subject' => 'Verify your email address',
                        'from' => 'LazyUI <no-reply@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Account verification CTA with expiry notice and fallback link.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'actionUrl' => 'https://app.example.com/email/verify/42/9a8f1c2e',
                            'expiresIn' => '60 minutes',
                        ],
                    ],
                    'reset-password' => [
                        'label' => 'Reset Password',
                        'subject' => 'Reset your password',
                        'from' => 'LazyUI Security <security@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Password reset link with security notice and raw fallback URL.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'actionUrl' => 'https://app.example.com/reset-password/8c4f1a2d9e7b',
                            'expiresIn' => '60 minutes',
                        ],
                    ],
                    'otp' => [
                        'label' => 'OTP / 2FA Code',
                        'subject' => 'Your verification code is 842 910',
                        'from' => 'LazyUI Security <security@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'High-contrast monospace 6-digit code for 2FA or passwordless login.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'code' => '842910',
                            'purpose' => 'complete your sign-in',
                            'expiresIn' => '10 minutes',
                        ],
                    ],
                    'magic-link' => [
                        'label' => 'Magic Sign-In Link',
                        'subject' => 'Sign in to LazyUI',
                        'from' => 'LazyUI <no-reply@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Passwordless single-use sign-in button with device & IP metadata.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'actionUrl' => 'https://app.example.com/auth/magic/6f2a9c4b1e',
                            'expiresIn' => '15 minutes',
                            'device' => 'Chrome 134 on macOS',
                            'ipAddress' => '203.0.113.42',
                        ],
                    ],
                    'welcome' => [
                        'label' => 'Welcome Onboarding',
                        'subject' => 'Welcome to LazyUI',
                        'from' => 'Ilham from LazyUI <hello@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Post-signup onboarding email with numbered quick-start checklist.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'actionText' => 'Open dashboard',
                            'actionUrl' => 'https://app.example.com/dashboard',
                        ],
                    ],
                    'password-changed' => [
                        'label' => 'Password Changed',
                        'subject' => 'Your password was changed',
                        'from' => 'LazyUI Security <security@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Security confirmation with timestamp, device, IP, and recovery CTA.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'changedAt' => 'Dec 16, 2026 · 21:45 WIB',
                            'device' => 'Chrome on macOS',
                            'ipAddress' => '203.0.113.42',
                            'resetUrl' => 'https://app.example.com/forgot-password',
                        ],
                    ],
                    'login-alert' => [
                        'label' => 'New Login Alert',
                        'subject' => 'New sign-in to your account',
                        'from' => 'LazyUI Security <security@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Unrecognized device/location sign-in alert with session review CTA.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'loginAt' => 'Dec 16, 2026 · 21:50 WIB',
                            'device' => 'Safari on iPhone 16',
                            'location' => 'Singapore',
                            'ipAddress' => '198.51.100.24',
                            'securityUrl' => 'https://app.example.com/settings/sessions',
                        ],
                    ],
                    'email-changed' => [
                        'label' => 'Email Changed',
                        'subject' => 'Confirm your new email address',
                        'from' => 'LazyUI Security <security@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia.new@example.com>',
                        'description' => 'Before/after email summary with confirmation CTA.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'oldEmail' => 'nadia@old-studio.com',
                            'newEmail' => 'nadia@velixs.com',
                            'actionUrl' => 'https://app.example.com/email/confirm/3d7e9f',
                            'expiresIn' => '30 minutes',
                        ],
                    ],
                ],
            ],
            'team' => [
                'label' => 'Team & Workspace',
                'items' => [
                    'invitation' => [
                        'label' => 'Workspace Invitation',
                        'subject' => "You're invited to join Velixs Studio",
                        'from' => 'LazyUI <no-reply@lazyui.velixs.com>',
                        'to' => 'Raka Pratama <raka@example.com>',
                        'description' => 'Team invite with inviter name, role, optional personal note, and expiry.',
                        'sample' => [
                            'inviterName' => 'Nadia Putri',
                            'teamName' => 'Velixs Studio',
                            'role' => 'Product Engineer',
                            'messageNote' => 'Hey Raka! Join the workspace so you can review the v1.2 dashboard components.',
                            'actionUrl' => 'https://app.example.com/invitations/accept/91f3b2',
                            'expiresIn' => '7 days',
                        ],
                    ],
                    'role-updated' => [
                        'label' => 'Role Updated',
                        'subject' => 'Your role in Velixs Studio was updated',
                        'from' => 'LazyUI <no-reply@lazyui.velixs.com>',
                        'to' => 'Raka Pratama <raka@example.com>',
                        'description' => 'Permission level update summary showing previous and new role.',
                        'sample' => [
                            'userName' => 'Raka',
                            'teamName' => 'Velixs Studio',
                            'oldRole' => 'Member',
                            'newRole' => 'Admin',
                            'changedBy' => 'Nadia Putri',
                            'actionUrl' => 'https://app.example.com/workspace',
                        ],
                    ],
                    'member-removed' => [
                        'label' => 'Member Removed',
                        'subject' => "You've been removed from Velixs Studio",
                        'from' => 'LazyUI <no-reply@lazyui.velixs.com>',
                        'to' => 'Raka Pratama <raka@example.com>',
                        'description' => 'Workspace offboarding notice with optional administrator note.',
                        'sample' => [
                            'userName' => 'Raka',
                            'teamName' => 'Velixs Studio',
                            'reason' => 'Contract engagement completed. Personal account access remains unaffected.',
                        ],
                    ],
                ],
            ],
            'billing' => [
                'label' => 'Billing & Transactional',
                'items' => [
                    'invoice-receipt' => [
                        'label' => 'Invoice Receipt',
                        'subject' => 'Payment receipt for INV-2026-0412',
                        'from' => 'LazyUI Billing <billing@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Itemized receipt with invoice metadata, subtotal, tax, total, and PDF link.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'invoiceNumber' => 'INV-2026-0412',
                            'paidAt' => 'Dec 16, 2026',
                            'paymentMethod' => 'Visa ending in 4242',
                            'subtotal' => '$69.00',
                            'tax' => '$0.00',
                            'total' => '$69.00',
                            'invoiceUrl' => 'https://app.example.com/billing/invoices/INV-2026-0412.pdf',
                        ],
                    ],
                    'payment-failed' => [
                        'label' => 'Payment Failed',
                        'subject' => 'Action required: payment failed for Pro Workspace Plan',
                        'from' => 'LazyUI Billing <billing@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Dunning alert with failure reason, automatic retry date, and update card CTA.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'planName' => 'Pro Workspace Plan',
                            'amount' => '$49.00',
                            'paymentMethod' => 'Visa ending in 4242',
                            'failureReason' => 'Your card was declined by the issuing bank.',
                            'nextRetryAt' => 'Dec 19, 2026',
                            'billingUrl' => 'https://app.example.com/billing/payment-methods',
                        ],
                    ],
                    'subscription-status' => [
                        'label' => 'Subscription Status',
                        'subject' => 'Your Pro Workspace Plan is now active',
                        'from' => 'LazyUI Billing <billing@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Reusable plan status email for upgrades, renewals, trials, or cancellations.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'badge' => 'Subscription Active',
                            'planName' => 'Pro Workspace Plan',
                            'amount' => '$49.00 / month',
                            'periodEnd' => 'Jan 16, 2027',
                            'actionUrl' => 'https://app.example.com/billing',
                        ],
                    ],
                    'order-confirmation' => [
                        'label' => 'Order Confirmation',
                        'subject' => 'Order ORD-88241 confirmed',
                        'from' => 'LazyUI Store <orders@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Purchase confirmation table with item quantities, prices, and total.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'orderNumber' => 'ORD-88241',
                            'orderedAt' => 'Dec 16, 2026 · 22:10',
                            'status' => 'Confirmed',
                            'total' => '$99.00',
                            'actionUrl' => 'https://app.example.com/orders/ORD-88241',
                        ],
                    ],
                ],
            ],
            'broadcast' => [
                'label' => 'Broadcast & Product',
                'items' => [
                    'announcement' => [
                        'label' => 'Broadcast Announcement',
                        'subject' => 'Introducing faster workflows in LazyUI',
                        'from' => 'LazyUI Team <updates@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'General campaign / company announcement with paragraphs, highlights box, CTA, and unsubscribe.',
                        'sample' => [
                            'badge' => 'Announcement',
                            'headline' => 'Introducing faster workflows in LazyUI',
                            'actionText' => 'Explore what is new',
                            'actionUrl' => 'https://lazyui.velixs.com/docs',
                            'secondaryText' => 'Read the blog post',
                            'secondaryUrl' => 'https://lazyui.velixs.com',
                            'unsubscribeUrl' => 'https://app.example.com/unsubscribe/token',
                        ],
                    ],
                    'changelog' => [
                        'label' => 'Product Changelog',
                        'subject' => "What's new in LazyUI v1.2.0",
                        'from' => 'LazyUI Releases <releases@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Periodic release notes digest with New / Improved / Fixed tags.',
                        'sample' => [
                            'version' => 'v1.2.0',
                            'releaseTitle' => "What's new in LazyUI",
                            'releaseDate' => 'December 2026',
                            'actionUrl' => 'https://lazyui.velixs.com/docs',
                            'unsubscribeUrl' => 'https://app.example.com/unsubscribe/token',
                        ],
                    ],
                    'maintenance' => [
                        'label' => 'Scheduled Maintenance',
                        'subject' => 'Upcoming infrastructure upgrade on LazyUI',
                        'from' => 'LazyUI Status <status@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Planned maintenance or incident notice with time window, impact, and status link.',
                        'sample' => [
                            'badge' => 'Scheduled Maintenance',
                            'windowStart' => 'Dec 18, 2026 · 02:00',
                            'windowEnd' => 'Dec 18, 2026 · 03:30',
                            'timezone' => 'UTC',
                            'statusUrl' => 'https://status.example.com',
                        ],
                    ],
                    're-engagement' => [
                        'label' => 'Re-Engagement / Promo',
                        'subject' => 'Your workspace is waiting on LazyUI',
                        'from' => 'LazyUI Team <hello@lazyui.velixs.com>',
                        'to' => 'Nadia Putri <nadia@example.com>',
                        'description' => 'Win-back or trial-ending email featuring an optional dashed monospace promo code.',
                        'sample' => [
                            'userName' => 'Nadia',
                            'badge' => 'Special Offer',
                            'promoCode' => 'WELCOME25',
                            'promoNote' => 'Use this code at checkout for 25% off your first 3 months.',
                            'actionUrl' => 'https://app.example.com/billing',
                            'unsubscribeUrl' => 'https://app.example.com/unsubscribe/token',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $sample
     */
    protected function buildUsageSnippet(string $viewName, string $subject, array $sample): string
    {
        $lines = [];
        foreach ($sample as $key => $value) {
            $exported = is_string($value) ? "'".str_replace("'", "\\'", $value)."'" : var_export($value, true);
            $lines[] = "        '{$key}' => {$exported},";
        }
        $withBody = implode("\n", $lines);
        $escapedSubject = str_replace("'", "\\'", $subject);

        return <<<PHP
// Option 1: Laravel Mailable
public function content(): Content
{
    return new Content(
        view: '{$viewName}',
        with: [
{$withBody}
        ],
    );
}

// Option 2: Laravel Notification (toMail)
public function toMail(object \$notifiable): MailMessage
{
    return (new MailMessage)
        ->subject('{$escapedSubject}')
        ->view('{$viewName}', [
{$withBody}
        ]);
}
PHP;
    }
}
