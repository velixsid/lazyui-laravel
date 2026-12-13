@extends('docs.layouts.app')

@section('title', $template['title'].' — LazyUI Docs')

@section('breadcrumb')
    <x-lazy::breadcrumb>
        <x-lazy::breadcrumb.item href="{{ route('docs.index') }}" navigate>Docs</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item>Templates</x-lazy::breadcrumb.item>
        <x-lazy::breadcrumb.item active>{{ $template['title'] }}</x-lazy::breadcrumb.item>
    </x-lazy::breadcrumb>
@endsection

@section('content')
    <div class="mx-auto flex w-full max-w-6xl items-start gap-10">
        <div data-docs-article class="min-w-0 flex-1 space-y-12 pb-16">
            {{-- Header --}}
            <header class="space-y-4 border-b border-subtle/80 pb-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <p class="text-xs font-medium text-muted">Templates</p>
                            <x-lazy::badge size="xs" variant="secondary">{{ $template['badge'] }}</x-lazy::badge>
                        </div>
                        <h1 class="mt-1 text-2xl font-medium tracking-tight text-primary">{{ $template['title'] }}</h1>
                        <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-secondary">
                            {{ $template['description'] }}
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <x-lazy::button
                            href="{{ $template['demo_url'] }}"
                            size="sm"
                            target="_blank"
                            class="whitespace-nowrap"
                        >
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M7 17 17 7" />
                                    <path d="M7 7h10v10" />
                                </svg>
                            </x-slot:icon>
                            {{ $template['demo_label'] }}
                        </x-lazy::button>
                    </div>
                </div>
            </header>

            {{-- Quick Install --}}
            <x-docs.section
                id="install"
                title="Install Command"
                description="Run the interactive command below — LazyUI automatically detects your existing panels and walks you through the setup."
            >
                <div class="space-y-4">
                    <x-docs.code lang="bash" :code="$template['quick_command']" />

                    <div>
                        <p class="mb-2 text-xs font-medium text-muted">Optional: pass flags directly (non-interactive)</p>
                        <x-docs.code lang="bash" :code="$template['flags_command']" />
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 pt-1">
                        <span class="mr-1 text-xs text-muted">Components used:</span>
                        @foreach ($template['requires'] as $requiredComponent)
                            <x-lazy::badge size="xs" variant="outline">{{ $requiredComponent }}</x-lazy::badge>
                        @endforeach
                    </div>
                </div>
            </x-docs.section>

            {{-- How It Works --}}
            <x-docs.section
                id="how-to-use"
                title="How to Use"
                description="Three quick steps from running the CLI command to opening the pages in your browser."
            >
                <div class="space-y-4">
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                        @foreach ($template['steps'] as $step)
                            <x-lazy::card padding="sm" class="border border-subtle">
                                <p class="text-xs font-semibold text-primary">{{ $step['title'] }}</p>
                                <p class="mt-1.5 text-xs leading-relaxed text-secondary">{{ $step['body'] }}</p>
                            </x-lazy::card>
                        @endforeach
                    </div>

                    <x-lazy::callout variant="info">
                        {{ $template['tips'] }}
                    </x-lazy::callout>
                </div>
            </x-docs.section>

            {{-- What's Created --}}
            <x-docs.section
                id="what-is-created"
                title="What Gets Created"
                description="Example file paths generated for your project."
            >
                <div class="divide-y divide-subtle overflow-hidden rounded-xl border border-subtle bg-card">
                    @foreach ($template['includes'] as $item)
                        <div class="flex flex-col gap-1 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-primary">{{ $item['name'] }}</p>
                                <p class="mt-0.5 text-xs text-secondary">{{ $item['note'] }}</p>
                            </div>
                            <code class="max-w-full shrink-0 overflow-x-auto rounded bg-elevated px-2 py-1 font-mono text-xs text-primary">{{ $item['path'] }}</code>
                        </div>
                    @endforeach
                </div>
            </x-docs.section>

            {{-- Live Demo Pages --}}
            <x-docs.section
                id="live-demo"
                title="Live Demo"
                description="Preview every page of this template directly in your browser."
            >
                <div class="flex flex-wrap items-center gap-2 rounded-xl border border-subtle bg-card p-4">
                    @foreach ($template['demo_links'] as $link)
                        <x-lazy::button
                            href="{{ $link['url'] }}"
                            size="sm"
                            variant="outline"
                            target="_blank"
                        >
                            {{ $link['label'] }}
                        </x-lazy::button>
                    @endforeach
                </div>
            </x-docs.section>
        </div>

        <x-docs.toc />
    </div>
@endsection
