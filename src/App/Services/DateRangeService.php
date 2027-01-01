<?php

declare(strict_types=1);

namespace App\Services;

use DateTimeImmutable;

final class DateRangeService
{
    public function resolve(string $period, ?string $start = null, ?string $end = null): array
    {
        $today = new DateTimeImmutable('today');

        if ($period === 'previous_month') {
            $first = $today->modify('first day of previous month');
            return ['start' => $first->format('Y-m-d'), 'end' => $first->modify('last day of this month')->format('Y-m-d')];
        }

        if ($period === 'current_year') {
            return ['start' => $today->format('Y-01-01'), 'end' => $today->format('Y-12-31')];
        }

        if ($period === 'custom') {
            $startDate = $this->parseDate($start);
            $endDate = $this->parseDate($end);
            if (!$startDate || !$endDate || $startDate > $endDate || $startDate > $today || $endDate > $today) {
                throw new \InvalidArgumentException('Choose a valid date range ending no later than today.');
            }
            return ['start' => $startDate->format('Y-m-d'), 'end' => $endDate->format('Y-m-d')];
        }

        $first = $today->modify('first day of this month');
        return ['start' => $first->format('Y-m-d'), 'end' => $first->modify('last day of this month')->format('Y-m-d')];
    }

    private function parseDate(?string $date): ?DateTimeImmutable
    {
        if ($date === null) {
            return null;
        }

        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed && $parsed->format('Y-m-d') === $date ? $parsed : null;
    }
}
