<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AffiliateVerification;
use Illuminate\Http\Request;

class AffiliateVerificationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'exchange'     => 'required|in:binance,mexc,bybit',
            'exchange_uid' => 'required|string|max:255',
            'screenshot'   => 'required|file|image|max:5120',
        ]);

        $user = $request->user();

        $existing = AffiliateVerification::where('uni_id', $user->uni_id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'You already have a ' . $existing->status . ' verification.',
            ], 422);
        }

        $path = $request->file('screenshot')->store('affiliate-screenshots', 'public');

        $verification = AffiliateVerification::create([
            'uni_id'          => $user->uni_id,
            'exchange'        => $data['exchange'],
            'exchange_uid'    => $data['exchange_uid'],
            'screenshot_path' => $path,
            'status'          => 'pending',
        ]);

        return response()->json([
            'message' => 'Verification submitted.',
            'data'    => $verification,
        ], 201);
    }

    public function show(Request $request)
    {
        $user = $request->user();

        $verifications = AffiliateVerification::where('uni_id', $user->uni_id)
            ->orderBy('created_at', 'desc')
            ->get();

        $hasApproved = $verifications->contains('status', 'approved');

        return response()->json([
            'data'         => $verifications,
            'has_approved' => $hasApproved,
        ]);
    }

    public function adminIndex(Request $request)
    {
        $query = AffiliateVerification::with(['user:id,uni_id,name,email']);

        if ($request->has('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $verifications = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json($verifications);
    }

    public function adminUpdate(Request $request, $id)
    {
        $data = $request->validate([
            'status'      => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $verification = AffiliateVerification::findOrFail($id);
        $verification->update($data);

        return response()->json([
            'message' => 'Verification updated.',
            'data'    => $verification->fresh('user'),
        ]);
    }
}
