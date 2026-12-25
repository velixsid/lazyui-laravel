<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>Floating / Top-Layer Clipping Playground — LazyUI</title>

    <script src="{{ asset('lazy/theme.js') }}" data-navigate-once></script>
    @vite(['resources/css/lazy/app.css', 'resources/js/lazy/app.js'])
</head>
<body class="min-h-dvh bg-canvas font-sans text-primary antialiased">
    @php
        $countries = [
            ['value' => 'id', 'label' => 'Indonesia', 'description' => 'Jakarta (UTC+7)'],
            ['value' => 'sg', 'label' => 'Singapore', 'description' => 'Singapore (UTC+8)'],
            ['value' => 'my', 'label' => 'Malaysia', 'description' => 'Kuala Lumpur (UTC+8)'],
            ['value' => 'jp', 'label' => 'Japan', 'description' => 'Tokyo (UTC+9)'],
            ['value' => 'kr', 'label' => 'South Korea', 'description' => 'Seoul (UTC+9)'],
            ['value' => 'us', 'label' => 'United States', 'description' => 'San Francisco (UTC-8)'],
            ['value' => 'gb', 'label' => 'United Kingdom', 'description' => 'London (UTC+0)'],
            ['value' => 'de', 'label' => 'Germany', 'description' => 'Berlin (UTC+1)'],
        ];

        $skills = [
            ['value' => 'laravel', 'label' => 'Laravel'],
            ['value' => 'livewire', 'label' => 'Livewire'],
            ['value' => 'tailwind', 'label' => 'Tailwind CSS'],
            ['value' => 'alpine', 'label' => 'Alpine.js'],
            ['value' => 'php', 'label' => 'PHP 8.4'],
            ['value' => 'postgres', 'label' => 'PostgreSQL'],
            ['value' => 'redis', 'label' => 'Redis'],
            ['value' => 'docker', 'label' => 'Docker'],
        ];
    @endphp

    <div class="mx-auto max-w-5xl space-y-8 px-4 py-10 sm:px-6">
        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-subtle pb-6">
            <div>
                <p class="font-mono text-xs uppercase tracking-wider text-muted">LazyUI · Test Playground</p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary">Floating &amp; Top-Layer Clipping Test</h1>
                <p class="mt-1 text-sm text-secondary">
                    Uji komponen floating di dalam Dialog, Sheet, Popover, dan container <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs">overflow-hidden + transform + contain: layout</code>.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-lazy::button size="sm" variant="secondary" onclick="window.LazySettings?.setTheme('toggle')">
                    Toggle Dark/Light
                </x-lazy::button>
                <x-lazy::button size="sm" variant="secondary" onclick="window.LazySettings?.setStyle('shadow')">Shadow</x-lazy::button>
                <x-lazy::button size="sm" variant="secondary" onclick="window.LazySettings?.setStyle('border')">Border</x-lazy::button>
                <x-lazy::button size="sm" variant="secondary" onclick="window.LazySettings?.setStyle('flat')">Flat</x-lazy::button>
            </div>
        </div>

        {{-- DataTable Skeleton & Initial Load (Top for quick refresh testing) --}}
        <section class="space-y-4">
            <div>
                <h2 class="text-base font-medium text-primary">DataTable Skeleton &amp; Loading (<code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs">src="/test/api/datatable"</code>)</h2>
                <p class="text-sm text-secondary">Refresh halaman untuk melihat skeleton shimmer selama latency simulasi <strong>900ms</strong> sebelum tabel SSR tampil halus tanpa glitch. Search/paginate berikutnya memakai pulse pada baris yang sudah ada.</p>
            </div>

            <x-lazy::datatable
                id="test-ssr-datatable"
                src="{{ route('test.api.datatable') }}"
                :server-side="true"
                :page-length="5"
                hoverable
            >
                <x-slot:header>
                    <x-lazy::datatable.search placeholder="Cari nama, email, atau divisi..." />

                    <div class="flex flex-wrap items-center gap-2">
                        <x-lazy::datatable.filters mode="popover" title="Filter Data">
                            <x-lazy::select
                                name="department"
                                label="Department (Custom Select)"
                                size="sm"
                                searchable
                                clearable
                                placeholder="All departments"
                                :options="[
                                    ['value' => 'Engineering', 'label' => 'Engineering'],
                                    ['value' => 'Design', 'label' => 'Design'],
                                    ['value' => 'Product', 'label' => 'Product'],
                                    ['value' => 'Marketing', 'label' => 'Marketing'],
                                    ['value' => 'Operations', 'label' => 'Operations'],
                                    ['value' => 'Finance', 'label' => 'Finance'],
                                ]"
                            />
                        </x-lazy::datatable.filters>

                        <x-lazy::datatable.length :menu="[5, 10, 25]" />
                    </div>
                </x-slot:header>

                <x-slot:columns>
                    <x-lazy::datatable.column data="name" label="Name" />
                    <x-lazy::datatable.column data="email" label="Email" />
                    <x-lazy::datatable.column data="department" label="Department" />
                    <x-lazy::datatable.column data="joined_at" label="Joined" align="end" />
                </x-slot:columns>

                <x-slot:footer>
                    <x-lazy::datatable.info />
                    <x-lazy::datatable.pagination />
                </x-slot:footer>
            </x-lazy::datatable>

            <x-lazy::datatable
                id="test-client-datatable"
                density="compact"
                :page-length="5"
                :animate="false"
                hoverable
            >
                <x-slot:header>
                    <span class="text-xs font-medium text-secondary">Client-Side (Static Rows · <code class="font-mono">animate="false"</code>)</span>
                    <x-lazy::datatable.search placeholder="Cari..." />
                </x-slot:header>

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Location</th>
                        <th class="dt-align-end">Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Budi Santoso</td>
                        <td>Senior Engineer</td>
                        <td>Jakarta</td>
                        <td class="dt-align-end">2024-02-12</td>
                    </tr>
                    <tr>
                        <td>Siti Aminah</td>
                        <td>Product Designer</td>
                        <td>Bandung</td>
                        <td class="dt-align-end">2023-11-05</td>
                    </tr>
                    <tr>
                        <td>Rizky Pratama</td>
                        <td>Product Manager</td>
                        <td>Surabaya</td>
                        <td class="dt-align-end">2024-06-21</td>
                    </tr>
                </tbody>
            </x-lazy::datatable>
        </section>

        {{-- Action Triggers --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-lazy::card title="1. Compact Dialog" description="Select, Autocomplete, Pickers, Dropdown, Popover, Context Menu & Toast di dalam Dialog sempit.">
                <x-lazy::button class="w-full" data-lazy-dialog-open="test-compact-dialog">
                    Buka Compact Dialog
                </x-lazy::button>
            </x-lazy::card>

            <x-lazy::card title="2. Bottom-Edge Dialog" description="Dialog pendek dengan select & date picker mepet bagian bawah (paling sering kena potong).">
                <x-lazy::button class="w-full" data-lazy-dialog-open="test-edge-dialog">
                    Buka Bottom-Edge Dialog
                </x-lazy::button>
            </x-lazy::card>

            <x-lazy::card title="3. Sheet Drawer" description="Uji semua custom input, dropdown, dan toast di dalam slide-over Sheet.">
                <x-lazy::button class="w-full" data-lazy-sheet-open="test-floating-sheet">
                    Buka Sheet
                </x-lazy::button>
            </x-lazy::card>

            <x-lazy::card title="4. Tiptap in Dialog" description="Uji toolbar dropdown (Heading, Highlight, Link, Table) Tiptap di dalam Dialog.">
                <x-lazy::button class="w-full" data-lazy-dialog-open="test-tiptap-dialog">
                    Buka Tiptap Dialog
                </x-lazy::button>
            </x-lazy::card>
        </div>

        {{-- Scenario 5: Cramped overflow-hidden + transform + contain: layout card --}}
        <section class="space-y-3">
            <div>
                <h2 class="text-base font-medium text-primary">5. Container <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs">overflow-hidden</code> + <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs">transform</code> + <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs">contain: layout</code></h2>
                <p class="text-sm text-secondary">Kotak di bawah sengaja diberi tinggi sempit dan clipping ketat. Semua dropdown harus keluar bebas tanpa terpotong.</p>
            </div>

            <div
                class="lazy-surface relative overflow-hidden rounded-2xl bg-card p-4"
                style="transform: translateZ(0); contain: layout;"
            >
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    <x-lazy::select
                        name="box_country"
                        label="Select"
                        :options="$countries"
                        searchable
                        placeholder="Pilih negara..."
                    />

                    <x-lazy::autocomplete
                        name="box_skill"
                        label="Autocomplete"
                        :options="$skills"
                        open-on-focus
                        placeholder="Cari skill..."
                    />

                    <x-lazy::date-picker
                        name="box_date"
                        label="Date Picker"
                        placeholder="Pilih tanggal..."
                    />

                    <x-lazy::time-picker
                        name="box_time"
                        label="Time Picker"
                        placeholder="Pilih jam..."
                    />

                    <x-lazy::color-picker
                        name="box_color"
                        label="Color Picker"
                        value="#6366f1"
                    />
                </div>
            </div>
        </section>

        {{-- Scenario 6: Nested Popover + Dropdown Submenu + Context Menu --}}
        <section class="space-y-3">
            <div>
                <h2 class="text-base font-medium text-primary">6. Nested Overlay (Select di dalam Popover, Submenu, &amp; Context Menu)</h2>
                <p class="text-sm text-secondary">Tes menekan <kbd class="rounded border border-subtle bg-elevated px-1.5 py-0.5 font-mono text-xs">Esc</kbd>: harus menutup overlay paling atas terlebih dulu.</p>
            </div>

            <div class="lazy-surface flex flex-wrap items-center gap-3 overflow-hidden rounded-2xl bg-card p-5" style="contain: layout;">
                <x-lazy::popover title="Filter di dalam Popover" description="Select & Date Picker di sini tidak boleh terpotong." arrow close-button>
                    <x-slot:trigger>
                        <x-lazy::button variant="secondary">Buka Popover (berisi Select)</x-lazy::button>
                    </x-slot:trigger>

                    <div class="space-y-3">
                        <x-lazy::select name="pop_country" label="Negara" :options="$countries" searchable />
                        <x-lazy::date-picker name="pop_date" label="Tanggal" />
                    </div>
                </x-lazy::popover>

                <x-lazy::dropdown>
                    <x-slot:trigger>
                        <x-lazy::button variant="secondary">Dropdown + Submenu</x-lazy::button>
                    </x-slot:trigger>

                    <x-lazy::dropdown.item>Profile</x-lazy::dropdown.item>
                    <x-lazy::dropdown.item>Billing</x-lazy::dropdown.item>
                    <x-lazy::dropdown.submenu label="Export As">
                        <x-lazy::dropdown.item>PDF Document</x-lazy::dropdown.item>
                        <x-lazy::dropdown.item>Excel (.xlsx)</x-lazy::dropdown.item>
                        <x-lazy::dropdown.item>CSV Plain</x-lazy::dropdown.item>
                    </x-lazy::dropdown.submenu>
                    <x-lazy::dropdown.separator />
                    <x-lazy::dropdown.item variant="danger">Delete</x-lazy::dropdown.item>
                </x-lazy::dropdown>

                <x-lazy::context-menu>
                    <div class="flex h-10 cursor-context-menu items-center rounded-xl border border-dashed border-strong px-4 text-xs text-secondary">
                        Klik kanan area ini (Context Menu)
                    </div>

                    <x-slot:menu>
                        <x-lazy::context-menu.item>Copy Link</x-lazy::context-menu.item>
                        <x-lazy::context-menu.submenu label="Move To">
                            <x-lazy::context-menu.item>Archive</x-lazy::context-menu.item>
                            <x-lazy::context-menu.item>Trash</x-lazy::context-menu.item>
                        </x-lazy::context-menu.submenu>
                        <x-lazy::context-menu.item variant="danger">Remove</x-lazy::context-menu.item>
                    </x-slot:menu>
                </x-lazy::context-menu>
            </div>
        </section>
        {{-- Scenario 7: SSR / Remote Loading Indicator --}}
        <section class="space-y-3">
            <div>
                <h2 class="text-base font-medium text-primary">7. Remote / SSR Loading Indicator (<code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs">src="/test/api/options"</code>)</h2>
                <p class="text-sm text-secondary">Simulasi latency server 700ms. Saat dibuka atau diketik, indikator loading langsung tampil di body panel sebelum data datang.</p>
            </div>

            <div class="lazy-surface grid gap-4 rounded-2xl bg-card p-5 sm:grid-cols-2">
                <x-lazy::select
                    name="ssr_country"
                    label="Remote Select (SSR)"
                    src="{{ route('test.api.options') }}"
                    clearable
                    placeholder="Klik untuk load data..."
                    loading-text="Memuat daftar negara..."
                />

                <x-lazy::autocomplete
                    name="ssr_autocomplete"
                    label="Remote Autocomplete (SSR)"
                    src="{{ route('test.api.options') }}"
                    open-on-focus
                    clearable
                    placeholder="Fokus atau ketik negara..."
                    loading-text="Mencari data..."
                />
            </div>
        </section>

        {{-- Scenario 8: Pinnable Sidebar Navigation --}}
        <section class="space-y-3">
            <div>
                <h2 class="text-base font-medium text-primary">8. Pinnable Navigation (<code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs">&lt;x-lazy::layout.nav pinnable&gt;</code>)</h2>
                <p class="text-sm text-secondary">Hover item untuk pin/unpin (maks 3 pin di demo ini). State tersimpan di <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs">localStorage</code>; Dashboard sengaja di-exclude (<code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-xs">:pinnable="false"</code>).</p>
            </div>

            <div class="lazy-surface max-w-xs rounded-2xl bg-sidebar p-3">
                <x-lazy::layout.nav id="test-pinnable-nav" label="Test Sidebar" pinnable :max-pins="3">
                    <x-lazy::layout.nav.group label="Workspace">
                        <x-lazy::layout.nav.item href="/test" :active="true" :pinnable="false">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6.5h-5V21H4a1 1 0 0 1-1-1z" /></svg>
                            </x-slot:icon>
                            Dashboard (Fixed)
                        </x-lazy::layout.nav.item>

                        <x-lazy::layout.nav.item href="/docs" badge="12">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" /></svg>
                            </x-slot:icon>
                            Documentation
                        </x-lazy::layout.nav.item>

                        <x-lazy::layout.nav.item href="/templates/crud" pin-id="users-crud">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4" /><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0-3-3.85" /></svg>
                            </x-slot:icon>
                            Users CRUD
                        </x-lazy::layout.nav.item>

                        <x-lazy::layout.nav.item href="/templates/crud-single" badge="New">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3" /><path d="M3 9h18M9 21V9" /></svg>
                            </x-slot:icon>
                            Single-Page CRUD
                        </x-lazy::layout.nav.item>

                        <x-lazy::layout.nav.group label="Auth Templates" collapsible open>
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4" /></svg>
                            </x-slot:icon>
                            <x-lazy::layout.nav.item href="/templates/auth-split/login">Auth Split Login</x-lazy::layout.nav.item>
                            <x-lazy::layout.nav.item href="/templates/auth-full/login">Auth Full Login</x-lazy::layout.nav.item>
                        </x-lazy::layout.nav.group>
                    </x-lazy::layout.nav.group>
                </x-lazy::layout.nav>
            </div>
        </section>
    </div>

    {{-- DIALOG 1: Compact All-in-One Dialog --}}
    <x-lazy::dialog
        id="test-compact-dialog"
        size="sm"
        title="All Floating Components in Dialog"
        description="Buka dropdown di bawah lalu periksa apakah keluar bebas dari batas dialog, dan tes tekan Esc 1x (harus tutup dropdown dulu, bukan dialog)."
    >
        <div class="space-y-4">
            <x-lazy::select
                name="dlg_country"
                label="Select (Searchable)"
                :options="$countries"
                searchable
                clearable
                placeholder="Pilih negara..."
            />

            <x-lazy::autocomplete
                name="dlg_skills"
                label="Autocomplete (Multiple Tags)"
                :options="$skills"
                multiple
                open-on-focus
                placeholder="Ketik atau pilih skill..."
            />

            <div class="grid grid-cols-2 gap-3">
                <x-lazy::date-picker name="dlg_date" label="Date Picker" />
                <x-lazy::time-picker name="dlg_time" label="Time Picker" />
            </div>

            <x-lazy::color-picker name="dlg_color" label="Color Picker" value="#10b981" alpha />

            <div class="flex flex-wrap items-center gap-2 pt-1">
                <x-lazy::dropdown>
                    <x-slot:trigger>
                        <x-lazy::button size="sm" variant="secondary">Dropdown</x-lazy::button>
                    </x-slot:trigger>
                    <x-lazy::dropdown.item>Duplicate</x-lazy::dropdown.item>
                    <x-lazy::dropdown.submenu label="Share">
                        <x-lazy::dropdown.item>Copy URL</x-lazy::dropdown.item>
                        <x-lazy::dropdown.item>Email Team</x-lazy::dropdown.item>
                    </x-lazy::dropdown.submenu>
                    <x-lazy::dropdown.item variant="danger">Delete</x-lazy::dropdown.item>
                </x-lazy::dropdown>

                <x-lazy::popover title="Popover di Dialog" arrow close-button>
                    <x-slot:trigger>
                        <x-lazy::button size="sm" variant="secondary">Popover</x-lazy::button>
                    </x-slot:trigger>
                    <x-lazy::select name="dlg_pop_country" label="Select in Popover" :options="$countries" />
                </x-lazy::popover>

                <x-lazy::button size="sm" variant="secondary" onclick="window.LazyToast?.success('Toast di atas Dialog!', { description: 'Harus tampil jelas di depan backdrop modal.' })">
                    Test Toast
                </x-lazy::button>
            </div>
        </div>

        <x-slot:footer>
            <div class="flex justify-end gap-2">
                <x-lazy::button variant="secondary" data-lazy-dialog-close>Tutup</x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::dialog>

    {{-- DIALOG 2: Short Bottom-Edge Dialog --}}
    <x-lazy::dialog
        id="test-edge-dialog"
        size="xs"
        title="Bottom-Edge Clip Test"
        description="Dialog ekstra sempit. Panel select & autocomplete pasti melebihi tinggi dialog."
    >
        <div class="space-y-3">
            <x-lazy::select
                name="edge_country"
                label="Negara"
                :options="$countries"
                searchable
                placeholder="Pilih negara..."
            />

            <x-lazy::autocomplete
                name="edge_skill"
                label="Skill"
                :options="$skills"
                open-on-focus
                placeholder="Cari skill..."
            />
        </div>
    </x-lazy::dialog>

    {{-- SHEET 3: Drawer with Floating Components --}}
    <x-lazy::sheet
        id="test-floating-sheet"
        side="right"
        size="sm"
        title="Floating Components in Sheet"
        description="Cek clipping di sisi kanan/kiri/bawah Sheet."
    >
        <div class="space-y-4">
            <x-lazy::select name="sheet_country" label="Select" :options="$countries" searchable />
            <x-lazy::autocomplete name="sheet_skill" label="Autocomplete" :options="$skills" open-on-focus />
            <x-lazy::date-picker name="sheet_date" label="Date Picker" />
            <x-lazy::time-picker name="sheet_time" label="Time Picker" />
            <x-lazy::color-picker name="sheet_color" label="Color Picker" value="#f59e0b" />

            <div class="flex items-center gap-2">
                <x-lazy::dropdown position="bottom-end">
                    <x-slot:trigger>
                        <x-lazy::button size="sm" variant="secondary">Dropdown</x-lazy::button>
                    </x-slot:trigger>
                    <x-lazy::dropdown.item>Action 1</x-lazy::dropdown.item>
                    <x-lazy::dropdown.submenu label="More">
                        <x-lazy::dropdown.item>Sub Action A</x-lazy::dropdown.item>
                        <x-lazy::dropdown.item>Sub Action B</x-lazy::dropdown.item>
                    </x-lazy::dropdown.submenu>
                </x-lazy::dropdown>

                <x-lazy::button size="sm" variant="secondary" onclick="window.LazyToast?.info('Toast di atas Sheet!')">
                    Test Toast
                </x-lazy::button>
            </div>
        </div>
    </x-lazy::sheet>

    {{-- DIALOG 4: Tiptap inside Dialog --}}
    <x-lazy::dialog
        id="test-tiptap-dialog"
        size="lg"
        title="Tiptap Editor in Dialog"
        description="Buka dropdown Heading, Highlight, Link, atau Table di toolbar editor."
    >
        <x-lazy::tiptap
            name="dlg_content"
            label="Konten"
            placeholder="Ketik sesuatu lalu coba dropdown toolbar..."
        />

        <x-slot:footer>
            <div class="flex justify-end">
                <x-lazy::button variant="secondary" data-lazy-dialog-close>Tutup</x-lazy::button>
            </div>
        </x-slot:footer>
    </x-lazy::dialog>

    <x-lazy::toast />
</body>
</html>
