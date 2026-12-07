<?php

namespace App\Http\Controllers;

use App\Models\FlashSale;
use App\Models\LiveShopping;
use Illuminate\Http\Request;

class LiveSaleController extends Controller
{
    /**
     * Display the Live Shopping and Flash Sale page.
     */
    public function index()
    {
        $now = now();

        // Active Flash Sales
        $activeFlashSales = FlashSale::with(['product.category'])
            ->where('is_active', true)
            ->where('start_time', '<=', $now)
            ->where('end_time', '>=', $now)
            ->whereColumn('stock_sold', '<', 'stock_promo')
            ->orderBy('end_time', 'asc')
            ->get();

        // Upcoming Flash Sales
        $upcomingFlashSales = FlashSale::with(['product.category'])
            ->where('is_active', true)
            ->where('start_time', '>', $now)
            ->orderBy('start_time', 'asc')
            ->take(6)
            ->get();

        // Nearest end time for countdown (in ISO format for JS)
        $nearestEndSale = $activeFlashSales->sortBy('end_time')->first();
        $countdownTarget = $nearestEndSale ? $nearestEndSale->end_time->toIso8601String() : null;

        // Live Shopping Events
        $ongoingLives = LiveShopping::where('status', 'live')
            ->orderBy('schedule_time', 'desc')
            ->get();

        $upcomingLives = LiveShopping::where('status', 'upcoming')
            ->orderBy('schedule_time', 'asc')
            ->get();

        $endedLives = LiveShopping::where('status', 'ended')
            ->orderBy('schedule_time', 'desc')
            ->take(6)
            ->get();

        return view('live-sale.index', compact(
            'activeFlashSales',
            'upcomingFlashSales',
            'countdownTarget',
            'ongoingLives',
            'upcomingLives',
            'endedLives'
        ));
    }
}
