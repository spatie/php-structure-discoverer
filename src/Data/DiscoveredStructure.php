<?php

namespace Spatie\StructureDiscoverer\Data;

use ReflectionClass;
use Spatie\StructureDiscoverer\Enums\DiscoveredStructureType;

abstract class DiscoveredStructure
{
    public function __construct(
        public string $name,
        public string $file,
        public string $namespace,
    ) {
    }

    abstract public function getType(): DiscoveredStructureType;

    /**
     * @param ReflectionClass<object> $reflection
     */
    abstract public static function fromReflection(ReflectionClass $reflection): DiscoveredStructure;

    /** @return array<int, string> */
    public function getUnresolvedChainReferences(): array
    {
        return [];
    }

    public function getFcqn(): string
    {
        return empty($this->namespace) ? $this->name : "{$this->namespace}\\{$this->name}";
    }
}
