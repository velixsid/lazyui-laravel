<?php

return [
    'file_notes' => [
        'resources/views/lazy-components/avatar-upload/index.blade.php' => 'Main <x-lazy::avatar-upload> frame, hover camera trigger, circular SVG progress ring, secondary action buttons, and hidden presign/remove inputs.',
        'resources/js/lazy/components/avatar-upload.js' => 'Zero-dependency avatar picker with drag & drop, Motion spring transitions, client-side accept/maxSize validation, Livewire wire:model upload, S3/R2 presigned PUT, and window.LazyAvatarUpload API.',
        'resources/css/lazy/components/avatar-upload.css' => 'Adaptive input surface styles (shadow, border, flat), drag-over halo, focus ring, hover camera zoom, and reduced-motion rules.',
    ],
    'props' => [
        '<x-lazy::avatar-upload>' => [
            ['name' => 'name', 'type' => '?string', 'default' => 'null', 'description' => 'Form field name (also used for Laravel $errors->first($name) lookup). In presign mode, placed on the hidden input instead of the raw file input.'],
            ['name' => 'id', 'type' => '?string', 'default' => 'auto', 'description' => 'Unique ID for the root wrapper (used by LazyAvatarUpload.get(id)). Generated automatically if omitted.'],
            ['name' => 'label', 'type' => '?string', 'default' => 'null', 'description' => 'Field label displayed above the avatar upload control.'],
            ['name' => 'labelTrailing', 'type' => '?string', 'default' => 'null', 'description' => 'Trailing text on the right side of the label row (also supported as a named slot).'],
            ['name' => 'src / value', 'type' => '?string', 'default' => 'null', 'description' => 'Existing avatar image URL (e.g. $user->avatar_url or Storage::url(...)). Presign mode also falls back to old($name).'],
            ['name' => 'nameFallback', 'type' => '?string', 'default' => 'null', 'description' => 'User or workspace name used to render 2-letter initials when no image is set.'],
            ['name' => 'size', 'type' => "'sm'|'md'|'lg'|'xl'|'2xl'", 'default' => "'lg'", 'description' => 'Avatar frame dimensions (40px, 48px, 64px, 80px, or 96px).'],
            ['name' => 'shape', 'type' => "'circle'|'square'", 'default' => "'circle'", 'description' => 'Avatar frame shape (rounded-full or size-matched squircle radius).'],
            ['name' => 'variant', 'type' => "'default'|'compact'", 'default' => "'default'", 'description' => 'Layout variant: default shows Upload/Change & Remove buttons alongside the avatar; compact renders only the interactive avatar frame with a corner remove badge.'],
            ['name' => 'accept', 'type' => 'string', 'default' => "'image/png,image/jpeg,image/webp'", 'description' => 'Accepted MIME types or file extensions validated both natively and client-side.'],
            ['name' => 'maxSize', 'type' => '?string', 'default' => "'2MB'", 'description' => 'Maximum file size (e.g. 500KB, 2MB, 5MB) enforced client-side before previewing or uploading.'],
            ['name' => 'presignUrl', 'type' => '?string', 'default' => 'null', 'description' => 'Endpoint for direct S3/R2 presigned PUT upload (POSTs { filename, content_type, size } and expects { url, key?, public_url?, headers? }).'],
            ['name' => 'removeName', 'type' => '?string', 'default' => 'null', 'description' => 'Hidden input name set to "1" when an existing avatar is removed in standard form mode. Defaults to remove_{name} when src/value is present.'],
            ['name' => 'uploadLabel', 'type' => '?string', 'default' => 'null', 'description' => 'Custom trigger button label (defaults dynamically to Upload when empty and Change when filled).'],
            ['name' => 'uploadingLabel', 'type' => 'string', 'default' => "'Uploading...'", 'description' => 'Button label shown alongside the spinner during presigned PUT or Livewire uploads.'],
            ['name' => 'removeLabel', 'type' => 'string', 'default' => "'Remove'", 'description' => 'Label / aria-label for the remove action button.'],
            ['name' => 'hint', 'type' => '?string', 'default' => 'null', 'description' => 'Helper text displayed below the control when no error is active.'],
            ['name' => 'error', 'type' => '?string', 'default' => 'null', 'description' => 'Explicit validation error message (automatically falls back to $errors->first($name)).'],
            ['name' => 'invalid', 'type' => 'bool', 'default' => 'false', 'description' => 'Manually marks the avatar frame with danger border styling.'],
            ['name' => 'disabled', 'type' => 'bool', 'default' => 'false', 'description' => 'Disables file selection, drag & drop, and removal.'],
            ['name' => 'required', 'type' => 'bool', 'default' => 'false', 'description' => 'Marks the field required (* on label and required on the active input).'],
        ],
    ],
    'slots' => [
        ['name' => 'labelTrailing', 'description' => 'Custom content aligned to the right side of the label row (overrides the labelTrailing prop).'],
    ],
    'events' => [
        [
            'name' => 'lazy-avatar-upload-change',
            'detail' => "{ file: ?File, url: ?string, key?: string, mode: 'standard'|'livewire'|'presign' }",
            'description' => 'Dispatched whenever the avatar changes (file picked, presigned/Livewire upload completed, or cleared).',
        ],
        [
            'name' => 'lazy-avatar-upload-uploaded',
            'detail' => '{ key: string, url: string, file: File }',
            'description' => 'Dispatched after a direct S3/R2 presigned PUT or Livewire wire:model upload succeeds.',
        ],
        [
            'name' => 'lazy-avatar-upload-remove',
            'detail' => '{ previousValue: ?string }',
            'description' => 'Dispatched when the user clicks Remove or clear() is called.',
        ],
        [
            'name' => 'lazy-avatar-upload-error',
            'detail' => '{ message: string, file?: File }',
            'description' => 'Dispatched when client-side validation (accept/maxSize) or an async upload fails.',
        ],
    ],
    'js_api' => [
        'title' => 'JavaScript API (window.LazyAvatarUpload)',
        'description' => 'Resolve an instance with LazyAvatarUpload.get(id) to open the file picker, clear or swap the avatar URL, and subscribe to upload events via .on().',
        'methods' => [
            ['name' => 'LazyAvatarUpload.get', 'signature' => '(id): AvatarUploadComponent|null', 'description' => 'Returns the AvatarUploadComponent instance for the given element ID.'],
            ['name' => 'avatar.open', 'signature' => '(): void', 'description' => 'Programmatically opens the native file selection dialog.'],
            ['name' => 'avatar.clear', 'signature' => '(): void', 'description' => 'Aborts any active upload, clears the preview/input, and dispatches remove & change events.'],
            ['name' => 'avatar.setUrl', 'signature' => '(url: ?string): void', 'description' => 'Updates the displayed avatar URL and hidden input value programmatically.'],
            ['name' => 'avatar.on', 'signature' => '(event, handler): () => void', 'description' => 'Subscribes to change, uploaded, remove, or error events. Returns an unsubscribe function.'],
        ],
        'example' => <<<'JS'
const uploader = LazyAvatarUpload.get('profile-avatar');

if (uploader) {
    uploader.on('uploaded', ({ key, url }) => {
        console.log('Avatar uploaded:', { key, url });
    });

    uploader.on('error', ({ message }) => {
        window.LazyToast?.error('Upload failed', message);
    });
}
JS,
    ],
    'notes' => [
        [
            'title' => 'Standard Laravel Form & Removal Flag',
            'body' => 'Without presignUrl or wire:model, the native <input type="file" name="..."> submits directly inside a multipart/form-data form. When an existing src/value is provided, a hidden input named remove_{name} (customizable via removeName) flips from 0 to 1 when the user clicks Remove.',
        ],
        [
            'title' => 'Direct S3 / R2 Presigned PUT Contract',
            'body' => 'Passing presignUrl switches the component to direct upload mode using the exact same contract as <x-lazy::filepond>: POSTs { filename, content_type, size } with CSRF token, PUTs the binary directly to data.url with progress ring feedback, and stores data.key || data.public_url || data.url in a hidden input named after name.',
        ],
        [
            'title' => 'Livewire wire:model Integration',
            'body' => 'Passing wire:model="photo" delegates uploads to Livewire\'s native lw.upload() and lw.removeUpload() while preserving client-side accept/maxSize validation, drag & drop, and the circular progress overlay.',
        ],
    ],
];
