<?php

namespace App\Http\Controllers;

use App\Models\CashPay;

class CashPayController extends Controller
{
    //
    public function getHistory($userId)
    {
        $search = request('search');

        $history = CashPay::with(['sender:id,username', 'receiver:id,username'])
            ->where(function ($query) use ($userId) {
                $query->where('sender_id', $userId)
                    ->orWhere('receiver_id', $userId);
            })
            ->when($search, function ($query, $search) {
                $query->whereHas('sender', fn($q) => $q->where('username', 'like', "%{$search}%"))
                    ->orWhereHas('receiver', fn($q) => $q->where('username', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $mapped = $history->getCollection()->map(function ($pay) use ($userId) {
            $isSender = $pay->sender_id == $userId;
            $direction = $isSender
                ? "You provided BDT ৳" . number_format($pay->amount) . " to " . ($pay->receiver->username ?? 'Unknown')
                : "You received BDT ৳" . number_format($pay->amount) . " from " . ($pay->sender->username ?? 'Unknown');

            return [
                'id' => $pay->id,
                'message' => $direction,
                'date' => $pay->created_at->format('F d, Y'),
            ];
        });

        return response()->json([
            'data' => $mapped,
            'links' => $history->linkCollection()->toArray()
        ]);
    }

    
}
