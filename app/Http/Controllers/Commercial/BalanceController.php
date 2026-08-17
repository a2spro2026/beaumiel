<?php

namespace App\Http\Controllers\Commercial;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\CommercialMetrics;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BalanceController extends Controller
{
    public function __invoke(Request $request, CommercialMetrics $metrics): View
    {
        $commercialId = $request->user()->id;
        $summary = $metrics->summary($commercialId);

        $payments = Payment::query()
            ->valid()
            ->whereHas('order', fn (Builder $query) => $query->forCommercial($commercialId))
            ->with(['order:id,number,client_id', 'order.client:id,name'])
            ->latest('paid_at')
            ->paginate(15);

        return view('commercial.balance.index', compact('summary', 'payments'));
    }
}
