<?php

use Pest\Plugins\Coverage;

$plugin = new Coverage();
$plugin->use();

pest()->extend(Coverage::class)
    ->use()
    ->include([
        'app/',
    ])
    ->exclude([
        'app/Models/',
    ]);

test('example', function () {
    expect(true)->toBeTrue();
});
