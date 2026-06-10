<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    public function notification(Request $request)
    {
        $midtrans = new MidtransService();
        $result   = $midtrans->handleNotification();

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    public function finish(Request $request)
    {
        return redirect()->route('checkout.success', $request->order_id);
    }
}
