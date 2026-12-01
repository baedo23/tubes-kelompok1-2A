<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MerchantController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $merchants = Merchant::with('user')->latest()->get();
        } else {
            abort_if($user->role !== 'merchant', 403);
            if (!$user->merchant) return redirect()->route('merchants.create');
            $merchants = Merchant::with('user')->where('user_id', $user->id)->get();
        }

        $totalPortions = $merchants->sum->saved_portions;
        $totalWasteKg = $merchants->sum->saved_waste_kg;

        return view('merchants.index', compact('merchants', 'totalPortions', 'totalWasteKg'));
    }

    public function create()
    {
        abort_if(Auth::user()->role !== 'merchant', 403);
        if (Auth::user()->merchant) return redirect()->route('merchants.index');
        return view('merchants.create');
    }

    public function store(Request $request)
    {
        abort_if(Auth::user()->role !== 'merchant', 403);

        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'category' => 'required|in:restoran,toko_roti,katering,hotel',
            'address' => 'required|string',
        ]);

        Merchant::create($validated + ['user_id' => Auth::id()]);
        return redirect()->route('merchants.index')->with('success', 'Profil mitra berhasil disimpan.');
    }

    public function edit(Merchant $merchant)
    {
        $user = Auth::user();
        abort_if($user->role !== 'admin' && $merchant->user_id !== $user->id, 403);
        return view('merchants.edit', compact('merchant'));
    }

    public function update(Request $request, Merchant $merchant)
    {
        $user = Auth::user();
        abort_if($user->role !== 'admin' && $merchant->user_id !== $user->id, 403);

        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'category' => 'required|in:restoran,toko_roti,katering,hotel',
            'address' => 'required|string',
        ]);

        $merchant->update($validated);
        return redirect()->route('merchants.index')->with('success', 'Profil mitra diperbarui.');
    }

    public function verify(Merchant $merchant)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $merchant->update(['is_verified' => !$merchant->is_verified]);
        return back()->with('success', 'Status verifikasi ' . $merchant->business_name . ' diperbarui.');
    }

    public function destroy(Merchant $merchant)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $merchant->delete();
        return back()->with('success', 'Data mitra berhasil dihapus.');
    }
}