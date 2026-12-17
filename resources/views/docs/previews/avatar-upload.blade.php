@php
    $defaultCode = <<<'BLADE'
<div class="grid gap-6 md:grid-cols-2">
    <x-lazy::avatar-upload
        name="avatar"
        label="Profile Photo"
        name-fallback="Nadia Putri"
        hint="Click or drag an image onto the avatar frame."
    />

    <x-lazy::avatar-upload
        name="existing_avatar"
        label="Existing Avatar"
        src="https://ui-avatars.com/api/?name=Rico+O&background=18181b&color=ffffff&size=256"
        name-fallback="Rico O"
        hint="Removing an existing image sets remove_existing_avatar=1."
    />
</div>
BLADE;

    $shapesSizesCode = <<<'BLADE'
<div class="flex flex-wrap items-center gap-6">
    <x-lazy::avatar-upload
        name="logo_sm"
        size="sm"
        shape="square"
        variant="compact"
        name-fallback="LU"
    />

    <x-lazy::avatar-upload
        name="avatar_md"
        size="md"
        variant="compact"
        name-fallback="Ilham"
    />

    <x-lazy::avatar-upload
        name="avatar_lg"
        size="lg"
        variant="compact"
        src="https://ui-avatars.com/api/?name=Velixs+Studio&background=27272a&color=ffffff&size=256"
        name-fallback="Velixs Studio"
    />

    <x-lazy::avatar-upload
        name="logo_xl"
        size="xl"
        shape="square"
        variant="compact"
        name-fallback="VS"
    />
</div>
BLADE;

    $presignCode = <<<'BLADE'
{{-- 1. Blade Component (Direct S3 / R2 Presigned PUT) --}}
<form method="POST" action="{{ route('profile.avatar.update') }}">
    @csrf
    @method('PUT')

    <x-lazy::avatar-upload
        id="workspace-avatar"
        name="avatar_key"
        label="Workspace Icon (Presigned S3 / R2)"
        shape="square"
        size="xl"
        name-fallback="Velixs"
        presign-url="{{ route('uploads.presign') }}"
        max-size="2MB"
        accept="image/png,image/jpeg,image/webp"
        hint="Uploads directly to S3/R2 and stores the resulting key in the hidden avatar_key input."
    />

    <x-lazy::button type="submit" size="sm" class="mt-4">Save Avatar</x-lazy::button>
</form>

{{-- 2. Laravel Backend Presign Controller (routes/web.php -> POST /uploads/presign) --}}
{{--
public function presign(Request $request): JsonResponse
{
    $data = $request->validate([
        'filename' => ['required', 'string', 'max:255'],
        'content_type' => ['required', 'in:image/png,image/jpeg,image/webp'],
        'size' => ['required', 'integer', 'max:2097152'],
    ]);

    $ext = pathinfo($data['filename'], PATHINFO_EXTENSION) ?: 'png';
    $key = 'avatars/' . Str::uuid() . '.' . $ext;

    ['url' => $url, 'headers' => $headers] = Storage::disk('s3')
        ->temporaryUploadUrl($key, now()->addMinutes(5), [
            'ContentType' => $data['content_type'],
        ]);

    return response()->json([
        'url' => $url,
        'key' => $key,
        'public_url' => Storage::disk('s3')->url($key),
        'headers' => $headers,
    ]);
}
--}}
BLADE;

    $statesCode = <<<'BLADE'
<div class="grid gap-6 md:grid-cols-2">
    <x-lazy::avatar-upload
        name="required_avatar"
        label="Required Avatar"
        name-fallback="Alex"
        :required="true"
        error="Please upload a profile picture under 2MB."
    />

    <x-lazy::avatar-upload
        name="locked_avatar"
        label="Disabled State"
        src="https://ui-avatars.com/api/?name=Locked+User&background=3f3f46&color=ffffff&size=256"
        name-fallback="Locked User"
        :disabled="true"
    />
</div>
BLADE;
@endphp

<div class="mb-10 space-y-8">
    <x-docs.preview
        title="Default Usage & Initials Fallback"
        description="Click the avatar frame, drag & drop an image, or use the action buttons. Supports initials fallback and automatic remove_{name} hidden flag for standard Laravel forms."
        :code="$defaultCode"
    >
        <div class="grid gap-6 md:grid-cols-2">
            <x-lazy::avatar-upload
                name="avatar"
                label="Profile Photo"
                name-fallback="Nadia Putri"
                hint="Click or drag an image onto the avatar frame."
            />

            <x-lazy::avatar-upload
                name="existing_avatar"
                label="Existing Avatar"
                src="https://ui-avatars.com/api/?name=Rico+O&background=18181b&color=ffffff&size=256"
                name-fallback="Rico O"
                hint="Removing an existing image sets remove_existing_avatar=1."
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Compact Variant, Shapes & Sizes"
        description="Use variant='compact' for profile headers or tight cards, and shape='square' for workspace or organization logos."
        :code="$shapesSizesCode"
    >
        <div class="flex flex-wrap items-center gap-6">
            <x-lazy::avatar-upload
                name="logo_sm"
                size="sm"
                shape="square"
                variant="compact"
                name-fallback="LU"
            />

            <x-lazy::avatar-upload
                name="avatar_md"
                size="md"
                variant="compact"
                name-fallback="Ilham"
            />

            <x-lazy::avatar-upload
                name="avatar_lg"
                size="lg"
                variant="compact"
                src="https://ui-avatars.com/api/?name=Velixs+Studio&background=27272a&color=ffffff&size=256"
                name-fallback="Velixs Studio"
            />

            <x-lazy::avatar-upload
                name="logo_xl"
                size="xl"
                shape="square"
                variant="compact"
                name-fallback="VS"
            />
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Presigned URL (S3 / R2 Direct PUT)"
        description="Live simulated presign flow: pick an image to watch POST /docs/demo/presign → direct XHR PUT with the circular SVG progress ring → hidden avatar_key payload update."
        :code="$presignCode"
    >
        <div class="w-full max-w-lg space-y-4">
            <x-lazy::avatar-upload
                id="workspace-avatar-demo"
                name="avatar_key"
                label="Workspace Icon (Presigned S3 / R2)"
                shape="square"
                size="xl"
                name-fallback="Velixs"
                presign-url="{{ route('docs.demo.presign') }}"
                max-size="2MB"
                accept="image/png,image/jpeg,image/webp"
                hint="Pick or drop an image to test the live presigned PUT flow and inspect the resulting key below."
            />

            <div class="rounded-xl border border-subtle/70 bg-sidebar/70 p-3">
                <div class="flex items-center justify-between gap-2 text-[11px] font-medium text-muted">
                    <span>Hidden Input &amp; Event Output</span>
                    <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[10px] text-secondary">name="avatar_key"</code>
                </div>
                <pre id="avatar-presign-output" class="mt-2 overflow-x-auto font-mono text-xs leading-relaxed text-secondary">Waiting for upload...</pre>
            </div>
        </div>

        <script>
            (() => {
                const bind = () => {
                    const uploader = window.LazyAvatarUpload?.get('workspace-avatar-demo');
                    const output = document.getElementById('avatar-presign-output');
                    if (!uploader || !output || output.dataset.bound === '1') return;
                    output.dataset.bound = '1';

                    uploader.on('uploaded', ({ key, file }) => {
                        output.classList.remove('text-danger', 'text-secondary');
                        output.classList.add('text-primary');
                        output.textContent = JSON.stringify({
                            status: 'uploaded',
                            hidden_input: { name: 'avatar_key', value: key },
                            file: { name: file?.name, type: file?.type, size: file?.size },
                        }, null, 2);
                        window.LazyToast?.success('Presigned upload complete', key);
                    });

                    uploader.on('remove', () => {
                        output.classList.remove('text-danger', 'text-primary');
                        output.classList.add('text-secondary');
                        output.textContent = JSON.stringify({
                            status: 'removed',
                            hidden_input: { name: 'avatar_key', value: '' },
                        }, null, 2);
                    });

                    uploader.on('error', ({ message }) => {
                        output.classList.remove('text-primary', 'text-secondary');
                        output.classList.add('text-danger');
                        output.textContent = JSON.stringify({ status: 'error', message }, null, 2);
                    });
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', bind);
                } else {
                    bind();
                }
                document.addEventListener('livewire:navigated', bind);
            })();
        </script>
    </x-docs.preview>

    <x-docs.preview
        title="Validation & Disabled States"
        description="Client-side maxSize and accept checks surface inline errors immediately, alongside server-side Laravel validation errors and disabled styling."
        :code="$statesCode"
    >
        <div class="grid gap-6 md:grid-cols-2">
            <x-lazy::avatar-upload
                name="required_avatar"
                label="Required Avatar"
                name-fallback="Alex"
                :required="true"
                error="Please upload a profile picture under 2MB."
            />

            <x-lazy::avatar-upload
                name="locked_avatar"
                label="Disabled State"
                src="https://ui-avatars.com/api/?name=Locked+User&background=3f3f46&color=ffffff&size=256"
                name-fallback="Locked User"
                :disabled="true"
            />
        </div>
    </x-docs.preview>
</div>
