<?php

namespace App\Http\Controllers;

use App\Models\MobileStylist;
use App\Models\Report;
use App\Models\Salon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reportable_type' => ['required', Rule::in(['salon', 'mobile_stylist'])],
            'reportable_id' => ['required', 'integer'],
            'reason' => ['required', 'string', 'max:150'],
            'details' => ['required', 'string', 'max:1500'],
        ]);

        $modelClass = $validated['reportable_type'] === 'salon' ? Salon::class : MobileStylist::class;
        $target = $modelClass::findOrFail($validated['reportable_id']);

        Report::create([
            'reporter_id' => $request->user()->id,
            'reportable_type' => $modelClass,
            'reportable_id' => $target->id,
            'reason' => $validated['reason'],
            'details' => $validated['details'],
            'status' => Report::STATUS_OPEN,
        ]);

        return back()->with('success', __('app.report_submitted'));
    }
}
