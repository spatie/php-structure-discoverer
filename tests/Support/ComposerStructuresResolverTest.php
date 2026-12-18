<?php

use Spatie\StructureDiscoverer\Data\DiscoveredClass;
use Spatie\StructureDiscoverer\Exceptions\CouldNotParseFile;
use Spatie\StructureDiscoverer\Support\ComposerStructuresResolver;
use Spatie\StructureDiscoverer\Tests\Fakes\FakeChildClass;
use Spatie\StructureDiscoverer\Tests\Fakes\FakeChildInterface;
use Spatie\StructureDiscoverer\Tests\Fakes\FakeRootClass;
use Spatie\StructureDiscoverer\Tests\Fixtures\Dependers\FakeChildClassDepender;
use Spatie\StructureDiscoverer\TokenParsers\MultiFileTokenParser;

it('can find structures outside the discovered structures', function () {
    $discovered = (new MultiFileTokenParser())->execute([
        __DIR__.'/../Fixtures/Dependers/FakeChildClassDepender.php',
    ]);

    $found = (new ComposerStructuresResolver())->execute($discovered);

    expect($found)->toHaveKeys([
        FakeChildClass::class,
        FakeRootClass::class,
        FakeChildInterface::class,
    ]);
});

it('will not look up structures for chains which are already resolved', function () {
    $discovered = [
        DiscoveredClass::fromReflection(new ReflectionClass(FakeChildClassDepender::class)),
    ];

    $found = (new ComposerStructuresResolver())->execute($discovered);

    expect($found)->toBeEmpty();
});

it('will skip structures outside the discovered structures which can not be parsed', function () {
    $discovered = (new MultiFileTokenParser())->execute([
        __DIR__.'/../Fixtures/Dependers/FakeChildClassDepender.php',
    ]);

    $failingParser = new class () extends MultiFileTokenParser {
        public function execute(array $filenames): array
        {
            throw new CouldNotParseFile($filenames[0], new Exception('Unknown token type'));
        }
    };

    $found = (new ComposerStructuresResolver($failingParser))->execute($discovered);

    expect($found)->toBeEmpty();
});
