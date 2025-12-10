<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stylist;
use App\Models\StylistSchedule;

class JadwalStylistController extends Controller
{
    /**
     * Menampilkan daftar jadwal stylist (bisa diakses user/stylist/admin)
     */
    public function index()
    {
        $schedules = StylistSchedule::with('stylist')->get();

        return view('admin.jadwalstylist.index', compact('schedules'));
    }

    /**
     * Admin – Form tambah jadwal
     */
    public function create()
    {
        $stylists = Stylist::all(); // dropdown stylist

        return view('admin.jadwalstylist.create', compact('stylists'));
    }

    /**
     * Admin – Simpan jadwal baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'stylist_id' => 'required|exists:stylists,id',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        StylistSchedule::create([
            'stylist_id' => $request->stylist_id,
            'day' => $request->day,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->route('admin.jadwalstylist.index')
            ->with('success', 'Jadwal stylist berhasil ditambahkan');
    }

    /**
     * Admin – Form edit jadwal
     */
    public function edit($id)
    {
        $schedule = StylistSchedule::findOrFail($id);
        $stylists = Stylist::all();

        return view('admin.jadwalstylist.edit', compact('schedule', 'stylists'));
    }

    /**
     * Admin – Update jadwal
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'stylist_id' => 'required|exists:stylists,id',
            'day' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $schedule = StylistSchedule::findOrFail($id);

        $schedule->update([
            'stylist_id' => $request->stylist_id,
            'day' => $request->day,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->route('admin.jadwalstylist.index')
            ->with('success', 'Jadwal stylist berhasil diperbarui');
    }

    /**
     * Admin – Hapus jadwal
     */
    public function destroy($id)
    {
        $schedule = StylistSchedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('admin.jadwalstylist.index')
            ->with('success', 'Jadwal stylist berhasil dihapus');
    }

    public function publicIndex()
    {
    $schedules = StylistSchedule::with('stylist')->get();

    return view('public.jadwalstylist.index', compact('schedules'));
    }

}
