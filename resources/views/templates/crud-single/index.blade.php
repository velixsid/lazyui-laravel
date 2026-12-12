@extends('templates.layouts.app')

@section('title', 'Users (Single Page)')

@section('content')
    <x-lazy::layout.container id="users-single-crud-page" size="wide" class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-primary">Users</h1>
                <p class="mt-1 text-sm text-muted">Create, inspect, edit, and delete users in place using slide-over sheets.</p>
            </div>

            <x-lazy::button size="sm" variant="secondary" square aria-label="Add User" title="Add User" data-crud-create>
                <x-slot:icon>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                </x-slot:icon>
            </x-lazy::button>
        </div>

        <x-lazy::datatable
            id="users-single-table"
            :src="route('templates.crud-single.index')"
            :server-side="true"
        >
            <x-slot:header>
                <x-lazy::datatable.search placeholder="Search users..." class="w-full sm:w-64" />

                <div class="flex items-center gap-2">
                    <x-lazy::datatable.column-toggle />
                </div>
            </x-slot:header>

            <x-slot:columns>
                <x-lazy::datatable.column data="name" label="Name" />
                <x-lazy::datatable.column data="email" label="Email" />
                <x-lazy::datatable.column data="role" label="Role" />
                <x-lazy::datatable.column data="status" label="Status" />
                <x-lazy::datatable.column data="salary" label="Salary" />
                <x-lazy::datatable.column label="Action" align="center" :orderable="false" :searchable="false" :hideable="false">
                    <x-lazy::dropdown position="bottom-end" width="w-40">
                        <x-lazy::dropdown.item data-crud-show="{{ route('templates.crud-single.show', ':row.id') }}">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
                            </x-slot:icon>
                            View
                        </x-lazy::dropdown.item>

                        <x-lazy::dropdown.item
                            data-crud-edit="{{ route('templates.crud-single.edit', ':row.id') }}"
                            data-crud-update="{{ route('templates.crud-single.update', ':row.id') }}"
                        >
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z"/></svg>
                            </x-slot:icon>
                            Edit
                        </x-lazy::dropdown.item>

                        <x-lazy::dropdown.separator />

                        <x-lazy::dropdown.item
                            variant="danger"
                            data-dt-delete="{row.id}"
                            data-dt-url="{{ route('templates.crud-single.destroy') }}"
                            data-dt-confirm="Delete {row.name}?"
                        >
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            </x-slot:icon>
                            Delete
                        </x-lazy::dropdown.item>
                    </x-lazy::dropdown>
                </x-lazy::datatable.column>
            </x-slot:columns>

            <x-slot:bulk>
                <x-lazy::button
                    size="xs"
                    variant="danger"
                    square
                    aria-label="Delete Selected"
                    title="Delete Selected"
                    data-dt-delete="{bulk.ids}"
                    data-dt-url="{{ route('templates.crud-single.destroy') }}"
                    data-dt-confirm="Delete {bulk.count} selected users?"
                >
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18" />
                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        </svg>
                    </x-slot:icon>
                </x-lazy::button>
            </x-slot:bulk>

            <x-slot:footer>
                <div class="flex items-center gap-3">
                    <x-lazy::datatable.length :menu="[10, 25, 50, 100]" />
                    <x-lazy::datatable.info />
                </div>
                <x-lazy::datatable.pagination />
            </x-slot:footer>
        </x-lazy::datatable>

        <x-lazy::sheet id="users-single-sheet" title="Create user" size="md">
            <x-lazy::form
                id="users-single-form"
                :action="route('templates.crud-single.store')"
                method="POST"
                ajax
                toast="each"
                novalidate
                disable-on-submit
            >
                <x-lazy::input
                    name="name"
                    label="Full name"
                    placeholder="Nadia Pratama"
                    required
                />

                <x-lazy::input
                    name="email"
                    type="email"
                    label="Email address"
                    placeholder="nadia@company.com"
                    required
                />

                <x-lazy::form.grid cols="2">
                    <x-lazy::select
                        name="role"
                        label="Role"
                        value="Member"
                        :options="[
                            ['value' => 'Admin', 'label' => 'Admin'],
                            ['value' => 'Engineer', 'label' => 'Engineer'],
                            ['value' => 'Designer', 'label' => 'Designer'],
                            ['value' => 'Reviewer', 'label' => 'Reviewer'],
                            ['value' => 'Editor', 'label' => 'Editor'],
                            ['value' => 'Viewer', 'label' => 'Viewer'],
                            ['value' => 'Member', 'label' => 'Member'],
                        ]"
                        required
                    />

                    <x-lazy::select
                        name="status"
                        label="Status"
                        value="active"
                        :options="[
                            ['value' => 'active', 'label' => 'Active'],
                            ['value' => 'pending', 'label' => 'Pending'],
                            ['value' => 'inactive', 'label' => 'Inactive'],
                        ]"
                        required
                    />
                </x-lazy::form.grid>

                <x-lazy::number-input
                    name="salary"
                    label="Annual salary"
                    prefix="$"
                    :min="0"
                    :step="1000"
                    hint="Yearly base in USD"
                    :value="65000"
                    required
                />
            </x-lazy::form>

            <x-slot:footer>
                <div class="flex items-center justify-end gap-2">
                    <x-lazy::button variant="ghost" data-lazy-sheet-close>Cancel</x-lazy::button>
                    <x-lazy::button type="submit" form="users-single-form" data-crud-submit>Create user</x-lazy::button>
                </div>
            </x-slot:footer>
        </x-lazy::sheet>

        <x-lazy::sheet id="users-single-view-sheet" title="User details" size="md">
            <dl class="divide-y divide-subtle/50">
                <div class="py-3 first:pt-0 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-xs font-medium text-muted">Full name</dt>
                    <dd data-crud-field="name" class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">—</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-xs font-medium text-muted">Email address</dt>
                    <dd data-crud-field="email" class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">—</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-xs font-medium text-muted">Role</dt>
                    <dd data-crud-field="role" class="mt-1 text-sm text-primary sm:col-span-2 sm:mt-0">—</dd>
                </div>
                <div class="py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-xs font-medium text-muted">Status</dt>
                    <dd data-crud-field="status" class="mt-1 text-sm capitalize text-primary sm:col-span-2 sm:mt-0">—</dd>
                </div>
                <div class="py-3 last:pb-0 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-xs font-medium text-muted">Annual salary</dt>
                    <dd data-crud-field="salary" data-crud-format="currency" class="mt-1 font-mono text-sm tabular-nums text-primary sm:col-span-2 sm:mt-0">—</dd>
                </div>
            </dl>

            <x-slot:footer>
                <div class="flex items-center justify-end">
                    <x-lazy::button variant="secondary" data-lazy-sheet-close>Close</x-lazy::button>
                </div>
            </x-slot:footer>
        </x-lazy::sheet>
    </x-lazy::layout.container>

    <script>
        (() => {
            const init = () => {
                const page = document.getElementById('users-single-crud-page');
                if (!page || page.dataset.crudInit === 'true' || !window.LazyForm) return;
                page.dataset.crudInit = 'true';

                const storeUrl = @json(route('templates.crud-single.store'));
                const defaults = { role: 'Member', status: 'active', salary: 65000 };
                const titleEl = document.getElementById('users-single-sheet-title');
                const submitBtn = page.querySelector('[data-crud-submit]');
                const viewSheetEl = document.getElementById('users-single-view-sheet');
                let loading = false;

                const fetchRecord = async (url) => {
                    if (loading || !url) return null;
                    loading = true;
                    try {
                        const res = await fetch(url, {
                            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            credentials: 'same-origin',
                        });
                        if (!res.ok) throw new Error('Failed to load user.');
                        const json = await res.json();
                        return json?.data ?? json;
                    } catch (err) {
                        window.LazyToast?.error(err?.message || 'Failed to load user.');
                        return null;
                    } finally {
                        loading = false;
                    }
                };

                page.addEventListener('click', async (event) => {
                    if (event.target.closest('[data-crud-create]')) {
                        window.LazyForm.get('users-single-form')?.setAction(storeUrl).setMethod('POST').clear(defaults);
                        if (titleEl) titleEl.textContent = 'Create user';
                        if (submitBtn) submitBtn.textContent = 'Create user';
                        window.LazySheet?.get('users-single-sheet')?.open();
                        return;
                    }

                    const editBtn = event.target.closest('[data-crud-edit]');
                    if (editBtn) {
                        const user = await fetchRecord(editBtn.getAttribute('data-crud-edit'));
                        if (!user) return;
                        window.LazyForm.get('users-single-form')
                            ?.setAction(editBtn.getAttribute('data-crud-update') || storeUrl)
                            .setMethod('PUT')
                            .fill(user);
                        if (titleEl) titleEl.textContent = 'Edit user';
                        if (submitBtn) submitBtn.textContent = 'Save changes';
                        window.LazySheet?.get('users-single-sheet')?.open();
                        return;
                    }

                    const showBtn = event.target.closest('[data-crud-show]');
                    if (showBtn) {
                        const user = await fetchRecord(showBtn.getAttribute('data-crud-show'));
                        if (!user) return;
                        viewSheetEl?.querySelectorAll('[data-crud-field]').forEach((el) => {
                            const value = user[el.dataset.crudField];
                            if (el.dataset.crudFormat === 'currency' && value !== null && value !== undefined && value !== '') {
                                el.textContent = `$${Number(value).toLocaleString('en-US')}/yr`;
                            } else {
                                el.textContent = value !== null && value !== undefined && value !== '' ? String(value) : '—';
                            }
                        });
                        window.LazySheet?.get('users-single-view-sheet')?.open();
                    }
                });

                window.LazyForm.get('users-single-form')?.on('after-submit', ({ status }) => {
                    if (status === 'success') {
                        window.LazySheet?.get('users-single-sheet')?.close();
                        window.LazyDataTable?.get('users-single-table')?.reload(false);
                    }
                });
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init, { once: true });
            } else {
                init();
            }
        })();
    </script>
@endsection
