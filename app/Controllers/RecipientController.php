<?php

namespace App\Http\Controllers;

use App\Models\Recipient;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecipientController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $recipients = Recipient::with('user')->latest()->get();
        } else {
            abort_if($user->role !== 'recipient', 403);
            if (!$user->recipient) return redirect()->route('recipients.create');
            $recipients = Recipient::with('user')->where('user_id', $user->id)->get();
        }

        return view('recipients.index', compact('recipients'));
    }

    public function create()
    {
        abort_if(Auth::user()->role !== 'recipient', 403);
        if (Auth::user()->recipient) return redirect()->route('recipients.index');
        return view('recipients.create');
    }

    public function store(Request $request)
    {
        abort_if(Auth::user()->role !== 'recipient', 403);

        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'organization_type' => 'required|in:panti_asuhan,komunitas_sosial,rumah_singgah,dapur_umum',
            'beneficiary_count' => 'required|integer|min:1',
            'address' => 'required|string',
        ]);

        $recipient = new Recipient($validated);
        $recipient->user_id = Auth::id();
        $recipient->save();
        return redirect()->route('recipients.index')->with('success', 'Profil lembaga penerima berhasil disimpan.');
    }

    public function edit(Recipient $recipient)
    {
        $user = Auth::user();
        abort_if($user->role !== 'admin' && $recipient->user_id !== $user->id, 403);
        return view('recipients.edit', compact('recipient'));
    }

    public function update(Request $request, Recipient $recipient)
    {
        $user = Auth::user();
        abort_if($user->role !== 'admin' && $recipient->user_id !== $user->id, 403);

        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'organization_type' => 'required|in:panti_asuhan,komunitas_sosial,rumah_singgah,dapur_umum',
            'beneficiary_count' => 'required|integer|min:1',
            'address' => 'required|string',
        ]);

        $recipient->update($validated);
        return redirect()->route('recipients.index')->with('success', 'Profil lembaga diperbarui.');
    }

    public function verify(Recipient $recipient)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $recipient->update(['is_verified' => !$recipient->is_verified]);
        return back()->with('success', 'Status verifikasi ' . $recipient->organization_name . ' diperbarui.');
    }

    public function destroy(Recipient $recipient)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $recipient->delete();
        return back()->with('success', 'Data penerima berhasil dihapus.');
    }
}