<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.stock-movements.index', [
            'movements' => StockMovement::with(['product', 'user'])->latest()->paginate(20),
        ]);
    }
}
