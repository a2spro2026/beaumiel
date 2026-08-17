<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

class CommercialMetrics
{
    /**
     * @return array{orders_count: int, sales_total: float, paid_total: float, remaining_total: float}
     */
    public function summary(
        int $commercialId,
        ?CarbonInterface $from = null,
        ?CarbonInterface $to = null
    ): array {
        $orders = Order::query()
            ->forCommercial($commercialId)
            ->notCancelled();

        $this->applyRange($orders, $from, $to);

        $ordersCount = (clone $orders)->count();
        $salesTotal = (float) (clone $orders)->sum('total');

        $payments = Payment::query()
            ->valid()
            ->whereHas('order', function (Builder $query) use ($commercialId, $from, $to): void {
                $query
                    ->forCommercial($commercialId)
                    ->notCancelled();

                $this->applyRange($query, $from, $to);
            });

        $paidTotal = (float) $payments->sum('amount');

        return [
            'orders_count' => $ordersCount,
            'sales_total' => $salesTotal,
            'paid_total' => $paidTotal,
            'remaining_total' => max(0, $salesTotal - $paidTotal),
        ];
    }

    private function applyRange(
        Builder $query,
        ?CarbonInterface $from,
        ?CarbonInterface $to
    ): void {
        if ($from) {
            $query->where('ordered_at', '>=', $from);
        }

        if ($to) {
            $query->where('ordered_at', '<=', $to);
        }
    }
}
