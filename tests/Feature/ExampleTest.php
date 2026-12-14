<?php

test('renders the LazyUI landing page with live workbench, presets, templates, and docs links', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('LAZYUI.')
        ->assertSee('Blade components you actually own.')
        ->assertSee('composer require velixs/lazyui')
        ->assertSee('Real components, live surface switching')
        ->assertSee('Sidebar Inset')
        ->assertSee('Dual Sidebar')
        ->assertSee('Auth (Split Screen)')
        ->assertSee('HTTP Error Pages')
        ->assertSee('AI Agent Skill')
        ->assertSee('property="og:image"', false)
        ->assertSee('images/og-lazyui.png', false)
        ->assertSee('name="twitter:card" content="summary_large_image"', false)
        ->assertSee('application/ld+json', false)
        ->assertSee(route('docs.index'), false)
        ->assertSee(route('docs.installation'), false);
});
