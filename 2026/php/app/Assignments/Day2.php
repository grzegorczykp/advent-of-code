<?php

declare(strict_types=1);

namespace App2026\Assignments;

final class Day2 extends \App2026\BaseAssignment
{
    private const array WAYPOINTS = ['r','o','y','g','b','v'];

    protected int $day = 2;

    protected function part1(): int
    {
        $cycleLength = count(self::WAYPOINTS);
        $waypointsOrder = array_flip(self::WAYPOINTS);
        $distance = 0;
        $currentPosition = 0;

        foreach (str_split($this->inputData) as $target) {
            $move = $waypointsOrder[$target] - $currentPosition;
            if ($move <= 0) {
                $move += $cycleLength;
            }
            $distance += $move;
            $currentPosition = $waypointsOrder[$target];
        }

        return $distance;
    }

    protected function part2(): int|string
    {
        $cycleLength = count(self::WAYPOINTS);
        $remainingTargets = array_count_values(str_split($this->inputData));
        $currentPosition = 0;
        $distance = 0;

        for ($left = strlen($this->inputData); $left > 0;) {
            $maxMove = $cycleLength;
            while (empty($remainingTargets[self::WAYPOINTS[$currentPosition]])) {
                $currentPosition = ($currentPosition - 1 + $cycleLength) % $cycleLength;
                $maxMove--;
            }
            $target = self::WAYPOINTS[$currentPosition];
            $sameRemaining = $remainingTargets[$target];
            unset($remainingTargets[$target]);
            $left -= $sameRemaining;
            $distance += $maxMove + $cycleLength * ($sameRemaining - 1);
        }

        return $distance;
    }
}
