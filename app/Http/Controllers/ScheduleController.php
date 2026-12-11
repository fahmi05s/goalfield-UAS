<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Field;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $fields = Field::where('status', 'active')->get();
        $query = Schedule::with('field')
            ->whereHas('field', function ($q) {
                $q->where('status', 'active');
            })
            ->where('date', '>=', today());
        $query->where(function ($q) {
            $q->where('date', '>', today())
                ->orWhere(function ($q) {
                    $q->where('date', today())
                        ->where('start_time', '>', now()->format('H:i:s'));
                });
        });

        if ($request->field_id) {
            $query->where('field_id', $request->field_id);
        }
        if ($request->date) {
            $query->where('date', $request->date);
        }
        $schedules = $query->orderBy('date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();


        return view(
            'frontend.schedules.index',
            compact('schedules', 'fields')
        );
    }
}
