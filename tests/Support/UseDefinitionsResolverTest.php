<?php

use Spatie\StructureDiscoverer\Data\Usage;
use Spatie\StructureDiscoverer\Support\UseDefinitionsResolver;
use Spatie\StructureDiscoverer\Tests\Fakes\Nested\FakeNestedInterface;

it('can parse uses', function () {
    $resolver = new UseDefinitionsResolver();

    $usages = $resolver->execute(__DIR__.'/../Fakes/FakeChildInterface.php');

    expect($usages)->toHaveCount(1);
    expect($usages->findForAlias('FakeNestedInterface'))->toBeInstanceOf(Usage::class);
    expect($usages->findForAlias('FakeNestedInterface')->fcqn)->toBe(FakeNestedInterface::class);
    expect($usages->findForAlias('FakeNestedInterface')->name)->toBe('FakeNestedInterface');
});

it('keeps parsing uses after function and const imports', function () {
    $file = tempnam(sys_get_temp_dir(), 'use-definitions-resolver');

    file_put_contents($file, <<<'PHP'
    <?php

    namespace App\Data;

    use function App\Support\{format, parse};
    use const App\Support\VERSION;
    use App\Enums\Status;
    use Modules\Shared\Data\{function helper, const LIMIT, LocationData};
    use App\Enums\Type;

    class ShipmentData
    {
    }
    PHP);

    $usages = (new UseDefinitionsResolver())->execute($file);

    unlink($file);

    expect($usages)->toHaveCount(3);
    expect($usages->findForAlias('Status')->fcqn)->toBe('App\Enums\Status');
    expect($usages->findForAlias('LocationData')->fcqn)->toBe('Modules\Shared\Data\LocationData');
    expect($usages->findForAlias('Type')->fcqn)->toBe('App\Enums\Type');
});

it('keeps parsing uses after a use statement closed by a close tag', function () {
    $file = tempnam(sys_get_temp_dir(), 'use-definitions-resolver');

    file_put_contents($file, <<<'PHP'
    <?php

    namespace App\Data;

    use App\Enums\Status ?>
    <?php

    use App\Enums\Type;

    class ShipmentData
    {
    }
    PHP);

    $usages = (new UseDefinitionsResolver())->execute($file);

    unlink($file);

    expect($usages)->toHaveCount(2);
    expect($usages->findForAlias('Status')->fcqn)->toBe('App\Enums\Status');
    expect($usages->findForAlias('Type')->fcqn)->toBe('App\Enums\Type');
});
