<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Metric;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $userId = (int) ($request->user()?->id ?? $request->input('user_id', 1));
        $query = Metric::query()->where('user_id', $userId);

        $start = $request->input('start_date');
        $end = $request->input('end_date');

        if ($start) {
            $query->whereDate('captured_at', '>=', Carbon::parse($start));
        }

        if ($end) {
            $query->whereDate('captured_at', '<=', Carbon::parse($end));
        }

        $metrics = $query->orderByDesc('captured_at')->limit(30)->get();

        return view('dashboard', [
            'metrics' => $metrics,
            'start' => $start,
            'end' => $end,
            'userId' => $userId,
        ]);
    }
}

