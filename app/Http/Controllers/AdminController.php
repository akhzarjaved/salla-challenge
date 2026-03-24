<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        /**
         * NOTE: For production grade application we'll have proper authentication and authorization for administrators
         * For now, we'll just check for the 'admin' query parameter.'
         */
        if ($request->query('admin') !== '1') {
            abort(403);
        }

        /**
         * NOTE: Pagination is applied (20 orders per page) to reduce database load.
         */
        $orders = Order::orderBy('id', 'desc')->paginate(20);
        $tickets = Ticket::orderBy('id', 'desc')->paginate(20);

        Log::info('Admin hit', ['request' => $request->all()]);

        return response()->json(compact('orders', 'tickets'));
    }
}
