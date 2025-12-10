<?php
// app/Http/Controllers/Stylist/ProfileController.php

namespace App\Http\Controllers\Stylist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $stylist = auth()->user()->stylist;

        if (!$stylist) {
            abort(403, 'Stylist profile not found');
        }

        return view('stylist.profile.edit', compact('stylist'));
    }

    public function update(Request $request)
    {
        $stylist = auth()->user()->stylist;

        if (!$stylist) {
            abort(403, 'Stylist profile not found');
        }

        $request->validate([
            'specialization' => 'nullable|string|max:255',
        ]);

        $stylist->update([
            'specialization' => $request->specialization,
        ]);

        return redirect()->route('stylist.profile.edit')
            ->with('success', 'Profil berhasil diupdate!');
    }
}