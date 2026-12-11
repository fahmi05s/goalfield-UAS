<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Models\Field;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $schedules = Schedule::with('field')
            ->whereHas('field', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->paginate(10)
            ->withQueryString();

        return view('admin.schedules.index', compact('schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fields = Field::where('status', 'active')->get();
        return view('admin.schedules.create', compact('fields'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'field_id' => 'required|exists:fields,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'price' => 'required|numeric|min:0',
        ]);

        $exists = Schedule::where('field_id', $validated['field_id'])
            ->where('date', $validated['date'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['start_time' => 'Jadwal sudah tersedia pada waktu yang dipilih.'])
                ->withInput();
        }

        $validated['stock'] = 1;

        Schedule::create($validated);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule)
    {
        // Protection
        if ($schedule->bookingDetails()->exists()) {
            return redirect()->route('admin.schedules.index')
                ->with('error', 'Jadwal sudah dipesan dan tidak dapat diubah.');
        }

        $fields = Field::where('status', 'active')->get();

        return view('admin.schedules.edit', compact('schedule', 'fields'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule)
    {
        if ($schedule->bookingDetails()->exists()) {
            return redirect()->route('admin.schedules.index')
                ->with('error', 'Jadwal sudah dipesan dan tidak dapat diubah.');
        }
        $validated = $request->validate([
            'field_id' => 'required|exists:fields,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'price' => 'required|numeric|min:0',
        ]);

        $exists = Schedule::where('field_id', $validated['field_id'])
            ->where('date', $validated['date'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->where('id', '!=', $schedule->id)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['start_time' => 'Jadwal sudah tersedia pada waktu yang dipilih.'])
                ->withInput();
        }

        $schedule->update($validated);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule)
    {
        // Protection
        if ($schedule->bookingDetails()->exists()) {
            return redirect()->route('admin.schedules.index')
                ->with('error', 'Jadwal sudah dipesan dan tidak dapat dihapus.');
        }

        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}
