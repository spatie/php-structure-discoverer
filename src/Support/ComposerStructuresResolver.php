<?php

namespace Spatie\StructureDiscoverer\Support;

use Composer\Autoload\ClassLoader;
use Spatie\StructureDiscoverer\Data\DiscoveredStructure;
use Spatie\StructureDiscoverer\Exceptions\CouldNotParseFile;
use Spatie\StructureDiscoverer\TokenParsers\MultiFileTokenParser;

class ComposerStructuresResolver
{
    public function __construct(
        protected MultiFileTokenParser $parser = new MultiFileTokenParser(),
    ) {
    }

    /**
     * @param array<string, DiscoveredStructure> $discovered
     *
     * @return array<string, DiscoveredStructure>
     */
    public function execute(array $discovered): array
    {
        if (! class_exists(ClassLoader::class, false)) {
            return [];
        }

        $loaders = ClassLoader::getRegisteredLoaders();

        $found = [];

        foreach ($discovered as $structure) {
            $this->resolveReferences($structure, $discovered, $found, $loaders);
        }

        return array_filter($found);
    }

    /**
     * @param array<string, DiscoveredStructure> $discovered
     * @param array<string, ?DiscoveredStructure> $found
     * @param array<string, ClassLoader> $loaders
     */
    protected function resolveReferences(
        DiscoveredStructure $structure,
        array $discovered,
        array &$found,
        array $loaders,
    ): void {
        foreach ($structure->getUnresolvedChainReferences() as $reference) {
            if (array_key_exists($reference, $discovered) || array_key_exists($reference, $found)) {
                continue;
            }

            $found[$reference] = $this->parse($reference, $loaders);

            if ($found[$reference] === null) {
                continue;
            }

            $this->resolveReferences($found[$reference], $discovered, $found, $loaders);
        }
    }

    /** @param array<string, ClassLoader> $loaders */
    protected function parse(string $fqcn, array $loaders): ?DiscoveredStructure
    {
        foreach ($loaders as $loader) {
            $file = $loader->findFile($fqcn);

            if ($file === false) {
                continue;
            }

            try {
                return $this->parser->execute([$file])[$fqcn] ?? null;
            } catch (CouldNotParseFile) {
                return null;
            }
        }

        return null;
    }
}
