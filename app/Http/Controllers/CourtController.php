<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CourtList;
use Brian2694\Toastr\Facades\Toastr;


class CourtController extends Controller
{
    public function __construct()
    {
        if (Auth::check() && Auth::user()->role !== 'lawyer' && Auth::user()->role !== 'staff') {
            abort(403, 'This action is unauthorized.');
        }
    }

    public function index()
    {
        $courts = CourtList::where('chamber_id', Auth::user()->chamber_id)->get();
        return view('courts.index', compact('courts'));
    }

    public function create()
    {
        return view('courts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'court_name' => 'required|string|max:255',
            'judge_name' => 'nullable|string|max:255',
        ]);

        $chamberId = Auth::user()->chamber_id;
        if (!$chamberId) {
            return redirect()->back()->withErrors(['error' => 'You are not associated with any chamber.']);
        } 
        $request->merge(['chamber_id' => $chamberId]);

        CourtList::create($request->all());

        toastr::success('Court added successfully.', 'Success');

       return redirect()->route('courts.index')->with('success', 'Court added successfully.');

    }

    public function edit(CourtList $court)
    {
        if (Auth::user()->isAdmin() || $court->chamber_id !== Auth::user()->chamber_id) {
            if (!Auth::user()->isAdmin()) {
                abort(403, 'This action is unauthorized.');
            }
        }
        return view('courts.edit', compact('court'));
    }

    public function update(Request $request, CourtList $court)
    {
        if (!Auth::user()->isAdmin() && $court->chamber_id !== Auth::user()->chamber_id) {
            abort(403, 'This action is unauthorized.');
        }

        $request->validate([
            'court_name' => 'required|string|max:255',
            'judge_name' => 'nullable|string|max:255',
        ]);

        $court->update($request->only(['court_name', 'judge_name']));
        toastr::success('Court updated successfully.', 'Success');
        return redirect()->route('courts.index')->with('success', 'Court updated successfully.');
    }

    public function destroy(CourtList $court)
    {
        if (!Auth::user()->isAdmin() && $court->chamber_id !== Auth::user()->chamber_id) {
            abort(403, 'This action is unauthorized.');
        }

        $court->delete();
        toastr::success('Court deleted successfully.', 'Success');
        return redirect()->route('courts.index')->with('success', 'Court deleted successfully.');
    }
}
