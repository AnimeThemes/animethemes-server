<?php

declare(strict_types=1);

use App\Models\Document\Page;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

test('nameable', function (): void {
    $page = Page::factory()->createOne();

    expect($page->getName())->toBeString();
});

test('has subtitle', function (): void {
    $page = Page::factory()->createOne();

    expect($page->getSubtitle())->toBeString();
});

test('previous', function (): void {
    $page = Page::factory()
        ->for(Page::factory(), Page::RELATION_PREVIOUS)
        ->createOne();

    expect($page->previous())->toBeInstanceOf(BelongsTo::class);
    expect($page->previous()->first())->toBeInstanceOf(Page::class);
});

test('next', function (): void {
    $page = Page::factory()
        ->for(Page::factory(), Page::RELATION_NEXT)
        ->createOne();

    expect($page->next())->toBeInstanceOf(BelongsTo::class);
    expect($page->next()->first())->toBeInstanceOf(Page::class);
});
