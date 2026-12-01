<?php

declare(strict_types=1);

namespace App2025\Assignments;

use Illuminate\Support\Collection;

final class Day7 extends \App2025\BaseAssignment
{
    protected int $day = 7;

    protected function parseInput(string $input): ?Collection
    {
        return collect(explode(PHP_EOL, $input))
            ->map(fn($line): array => str_split($line));
    }

    protected function part1(): int|string
    {
        $splits = 0;

        $data = $this->parsedDataArray;
        for ($r = 0, $totalRows = count($data); $r < $totalRows; $r++) {
            for ($c = 0, $totalColumns = count($data[$r]); $c < $totalColumns; $c++) {
                switch ($data[$r][$c]) {
                    case '|':
                    case 'S':
                        $data = $this->propagateBeam($data, $r + 1, $c);
                        break;
                    case '^':
                        if ($data[$r - 1][$c] !== '|') {
                            break;
                        }
                        $splits++;
                        $data = $this->propagateBeam($data, $r, $c + 1);
                        $data = $this->propagateBeam($data, $r, $c - 1);
                        $data = $this->propagateBeam($data, $r + 1, $c + 1);
                        $data = $this->propagateBeam($data, $r + 1, $c - 1);
                        break;
                }
            }
        }

        return $splits;
    }

    protected function part2(): int|string
    {
        return 0;
    }

    private function propagateBeam(array $grid, int $r, int $c): array
    {
        if (isset($grid[$r][$c]) && $grid[$r][$c] === '.') {
            $grid[$r][$c] = '|';
        }
        return $grid;
    }
}
