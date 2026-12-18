<?php

namespace Spatie\StructureDiscoverer\TokenParsers;

use Spatie\StructureDiscoverer\Collections\TokenCollection;
use Spatie\StructureDiscoverer\Data\Usage;

class UseTokenParser
{
    /**
     * @return Usage[]
     */
    public function execute(int $index, TokenCollection $tokens): array
    {
        if ($tokens->get($index)->is([T_FUNCTION, T_CONST])) {
            return [];
        }

        $prefix = '';

        if ($this->isGroupUse($index, $tokens)) {
            $prefix = ltrim($tokens->get($index)->text, '\\').'\\';

            $index += 3;
        }

        $usages = [];

        while ($tokens->get($index)?->is([T_FUNCTION, T_CONST, T_NAME_FULLY_QUALIFIED, T_NAME_QUALIFIED, T_STRING])) {
            $isFunctionOrConst = $tokens->get($index)->is([T_FUNCTION, T_CONST]);

            if ($isFunctionOrConst) {
                $index += 1;
            }

            $name = $prefix.ltrim($tokens->get($index)->text, '\\');
            $alias = null;

            if ($tokens->get($index + 1)?->is(T_AS)) {
                $alias = $tokens->get($index + 2)->text;

                $index += 2;
            }

            if (! $isFunctionOrConst) {
                $usages[] = new Usage($name, $alias);
            }

            $index += 1;

            if ($tokens->get($index)?->is(ord(','))) {
                $index += 1;
            }
        }

        return $usages;
    }

    private function isGroupUse(int $index, TokenCollection $tokens): bool
    {
        return $tokens->get($index + 1)?->is(T_NS_SEPARATOR) === true
            && $tokens->get($index + 2)?->is(ord('{')) === true;
    }
}
