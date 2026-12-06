<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Distribution;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DistributionController extends BaseController
{
    public function index()
    {
        $user = Auth::user();
        $query = Distribution::with(['claim.foodSurplus.merchant', 'claim.recipient'])->latest();

        if ($user->role === 'recipient') {
            $recipientId = $user->recipient?->id ?? 0;
            $query->whereHas('claim', fn($q) => $q->where('recipient_id', $recipientId));
        } elseif ($user->role === 'merchant') {
            $merchantId = $user->merchant?->id ?? 0;
            $query->whereHas('claim.foodSurplus', fn($q) => $q->where('merchant_id', $merchantId));
        }

        $distributions = $query->get();
        return view('distributions.index', compact('distributions'));
    }

    public function create(Request $request)
    {
        $pendingClaims = Claim::with(['foodSurplus.merchant', 'recipient'])
            ->where('status', 'approved')
            ->doesntHave('distribution')
            ->get();

        $selectedClaimId = $request->query('claim_id');
        return view('distributions.create', compact('pendingClaims', 'selectedClaimId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'claim_id' => 'required|exists:claims,id|unique:distributions,claim_id',
            'courier_name' => 'required|string|max:255',
            'portions_delivered' => 'required|integer|min:1',
            'distributed_at' => 'required|date',
            'proof_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,delivered',
        ]);

        if ($request->hasFile('proof_photo')) {
            $validated['proof_photo'] = $request->file('proof_photo')->store('distributions', 'public');
        }

        DB::transaction(function () use ($validated) {
            $distribution = Distribution::create($validated);
            if ($distribution->status === 'delivered') {
                $distribution->claim()->update(['status' => 'picked_up']);
            }
        });

        return redirect()->route('distributions.index')
            ->with('success', 'Berita acara penyaluran berhasil dicatat dan dampak CSR terhitung.');
    }

    public function edit(Distribution $distribution)
    {
        return view('distributions.edit', compact('distribution'));
    }

    public function update(Request $request, Distribution $distribution)
    {
        $validated = $request->validate([
            'courier_name' => 'required|string|max:255',
            'portions_delivered' => 'required|integer|min:1',
            'distributed_at' => 'required|date',
            'proof_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,delivered',
        ]);

        if ($request->hasFile('proof_photo')) {
            if ($distribution->proof_photo) {
                Storage::disk('public')->delete($distribution->proof_photo);
            }
            $validated['proof_photo'] = $request->file('proof_photo')->store('distributions', 'public');
        }

        DB::transaction(function () use ($validated, $distribution) {
            $distribution->update($validated);
            $distribution->claim()->update([
                'status' => $distribution->status === 'delivered' ? 'picked_up' : 'approved',
            ]);
        });

        return redirect()->route('distributions.index')->with('success', 'Data penyaluran diperbarui.');
    }

    public function destroy(Distribution $distribution)
    {
        DB::transaction(function () use ($distribution) {
            if ($distribution->proof_photo) {
                Storage::disk('public')->delete($distribution->proof_photo);
            }
            $distribution->claim()->update(['status' => 'approved']);
            $distribution->delete();
        });

        return back()->with('success', 'Catatan penyaluran dihapus.');
    }
}