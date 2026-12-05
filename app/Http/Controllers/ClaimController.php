<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\FoodSurplus;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClaimController extends BaseController
{
    public function index()
    {
        $user = Auth::user();
        $query = Claim::with(['foodSurplus.merchant', 'recipient.user', 'distribution'])->latest();

        if ($user->role === 'recipient') {
            $recipientId = $user->recipient?->id ?? 0;
            $query->where('recipient_id', $recipientId);
        } elseif ($user->role === 'merchant') {
            $merchantId = $user->merchant?->id ?? 0;
            $query->whereHas('foodSurplus', fn($q) => $q->where('merchant_id', $merchantId));
        }

        $claims = $query->get();
        return view('claims.index', compact('claims'));
    }

    public function create(Request $request)
    {
        $recipient = Auth::user()->recipient;
        abort_if(Auth::user()->role !== 'recipient', 403);
        if (!$recipient) return redirect()->route('recipients.create');

        $surpluses = FoodSurplus::with('merchant')->available()->get();
        $selectedSurplusId = $request->query('surplus_id');

        return view('claims.create', compact('surpluses', 'selectedSurplusId', 'recipient'));
    }

    public function store(Request $request)
    {
        $recipient = Auth::user()->recipient;
        abort_if(!$recipient, 403);

        if (!$recipient->is_verified) {
            return back()->withErrors(['recipient' => 'Lembaga penerima Anda belum diverifikasi Admin.']);
        }

        $validated = $request->validate([
            'food_surplus_id' => 'required|exists:food_surpluses,id',
            'claimed_portions' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated, $recipient) {
            $surplus = FoodSurplus::lockForUpdate()->findOrFail($validated['food_surplus_id']);

            if ($surplus->expired_at->isPast() || $surplus->remaining_portions < $validated['claimed_portions']) {
                return back()->withErrors(['claimed_portions' => 'Kuota porsi tidak mencukupi atau sudah kedaluwarsa.']);
            }

            $surplus->decrement('remaining_portions', $validated['claimed_portions']);

            Claim::create([
                'food_surplus_id' => $surplus->id,
                'recipient_id' => $recipient->id,
                'claimed_portions' => $validated['claimed_portions'],
                'pickup_code' => 'FS-' . strtoupper(Str::random(6)),
                'status' => 'approved',
            ]);

            return redirect()->route('claims.index')
                ->with('success', 'Klaim berhasil dibuat! Tunjukkan kode pickup saat pengambilan.');
        });
    }

    public function edit(Claim $claim)
    {
        abort_if($claim->status !== 'approved', 400);
        return view('claims.edit', compact('claim'));
    }

    public function update(Request $request, Claim $claim)
    {
        abort_if($claim->status !== 'approved', 400);

        $validated = $request->validate([
            'claimed_portions' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated, $claim) {
            $surplus = FoodSurplus::lockForUpdate()->findOrFail($claim->food_surplus_id);
            $diff = $validated['claimed_portions'] - $claim->claimed_portions;

            if ($diff > 0 && $surplus->remaining_portions < $diff) {
                return back()->withErrors(['claimed_portions' => 'Sisa kuota tidak mencukupi untuk penambahan porsi.']);
            }

            $surplus->decrement('remaining_portions', $diff);
            $claim->update(['claimed_portions' => $validated['claimed_portions']]);

            return redirect()->route('claims.index')->with('success', 'Jumlah porsi klaim diperbarui.');
        });
    }

    public function destroy(Claim $claim)
    {
        if ($claim->status === 'picked_up') {
            return back()->withErrors(['delete' => 'Klaim yang sudah disalurkan tidak dapat dibatalkan.']);
        }

        DB::transaction(function () use ($claim) {
            if ($claim->status === 'approved') {
                $claim->foodSurplus()->increment('remaining_portions', $claim->claimed_portions);
            }
            $claim->delete();
        });

        return back()->with('success', 'Klaim dibatalkan dan kuota dikembalikan ke katalog.');
    }
}