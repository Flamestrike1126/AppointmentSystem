<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClinicUpdate;
use Illuminate\Http\Request;

class ClinicUpdateController extends Controller
{
    public function index()
    {
        // REMOVED withCount('readBy') - NO PIVOT TABLE NEEDED
        $updates = ClinicUpdate::latest()->get();
        return view('admin.clinic_updates', compact('updates'));
    }

    public function store(Request $request)
{
    $request->validate([
        'title'   => 'required|max:255',
        'content' => 'required',
    ]);

    ClinicUpdate::create([
        'title'   => $request->input('title'),
        'content' => $request->input('content'),
        'read_by' => [],
    ]);

    return back()->with('success', 'Clinic update added.');
}



  public function update(Request $request, ClinicUpdate $clinic_update)
{
    $request->validate([
        'title'   => 'required|max:255',
        'content' => 'required',
    ]);

    $clinic_update->update([
        'title'   => $request->input('title'),
        'content' => $request->input('content'),
        'edited_at' => now(),

        // keep read_by as-is
    ]);

    return back()->with('success', 'Clinic update updated.');
}



    public function destroy(ClinicUpdate $clinic_update)
    {
        $clinic_update->delete();
        return back()->with('success', 'Clinic update deleted.');
    }
}
