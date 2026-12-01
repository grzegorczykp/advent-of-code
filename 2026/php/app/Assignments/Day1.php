<?php

declare(strict_types=1);

namespace App2026\Assignments;

use Illuminate\Support\Collection;

final class Day1 extends \App2026\BaseAssignment
{
    protected int $day = 1;

    protected function parseInput(string $input): ?Collection
    {
        $items = explode("\n", $input);

        $counts = [];
        foreach ($items as $item) {
            $counts[$item] ??= 0;
            $counts[$item]++;
        }
        asort($counts);
        return collect(array_keys($counts));
    }

    protected function parseInputCollectionWay(string $input): ?Collection
    {
        return collect(explode("\n", $input))
            ->countBy()
            ->sort()
            ->keys();
    }

    protected function part1(): int|string
    {
        return array_product(array_slice($this->parsedDataArray, -3));
    }

    protected function part2(): int|string
    {
        return array_product(array_slice($this->parsedDataArray, 0, 3));
    }
}
