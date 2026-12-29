<?php

namespace App\Http\Controllers;

use App\Models\CaseDiary;
use App\Models\CourtList;
use App\Models\CaseComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\TemplateProcessor;
use App\Models\Date;
use Brian2694\Toastr\Facades\Toastr;

class CaseDiaryController extends Controller
{
    public function __construct()
    {
        if (Auth::check() && !in_array(Auth::user()->role, ['admin', 'lawyer', 'staff'], true)) {
            abort(403, 'This action is unauthorized.');
        }
    }
    
    public function index(Request $request)
    {
        $cases = CaseDiary::query();

        if (Auth::user()->isAdmin()) {
            $cases = $cases->with('chamber');
        } else {
            $cases = $cases->where('chamber_id', Auth::user()->chamber_id);
        }

        $earliestFutureDate = Date::query()
            ->selectRaw('MIN(next_date)')
            ->whereColumn('dates.case_id', 'case_diaries.id')
            ->whereDate('next_date', '>', today());
        $earliestFutureDateSql = $earliestFutureDate->toSql();
        $earliestFutureDateBindings = $earliestFutureDate->getBindings();

        $cases = $cases
            ->addSelect(['earliest_future_date' => $earliestFutureDate])
            ->orderByRaw(
                "CASE WHEN ({$earliestFutureDateSql}) IS NULL THEN 1 ELSE 0 END ASC",
                $earliestFutureDateBindings
            )
            ->orderByRaw("({$earliestFutureDateSql}) ASC", $earliestFutureDateBindings)
            ->orderBy('case_number', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $courts = Auth::user()->isAdmin()
            ? CourtList::all()
            : CourtList::where('chamber_id', Auth::user()->chamber_id)->get();

        return view('cases.index', compact('cases', 'courts'));
    }

    public function setNextDate()
    {
        $cases = CaseDiary::query()
            ->whereDoesntHave('dates', function ($query) {
                $query->whereDate('next_date', '>', today());
            });

        if (Auth::user()->isAdmin()) {
            $cases->with('chamber');
        } else {
            $cases->where('chamber_id', Auth::user()->chamber_id);
        }

        $cases = $cases->latest()->get();

        return view('cases.set-next-date', compact('cases'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $date = $request->input('date');

        $cases = CaseDiary::query();

        if (Auth::user()->isAdmin()) {
            $cases->with('chamber');
        } else {
            $cases->where('chamber_id', Auth::user()->chamber_id);
        }

        if ($query) {
            $cases->where(function ($q) use ($query) {
                $q->where('case_number', 'like', "%{$query}%")
                    ->orWhereHas('court', function ($courtQuery) use ($query) {
                        $courtQuery->where('court_name', 'like', "%{$query}%");
                    })
                    ->orWhere('plaintiff_name', 'like', "%{$query}%")
                    ->orWhere('defendant_name', 'like', "%{$query}%")
                    ->orWhere('lawyer_side', 'like', "%{$query}%")
                    ->orWhere('client_mobile', 'like', "%{$query}%")
                    ->orWhere('short_order', 'like', "%{$query}%")
                    ->orWhere('details', 'like', "%{$query}%");
            });
        }
        
        if ($date) {
            $cases->whereDate('next_date', $date);
        }

        $cases = $cases->latest()->get();

        return response()->json([
            'html' => view('cases.partials.case-list-table', compact('cases'))->render()
        ]);
    }

    public function create()
    {
        $this->authorize('create', CaseDiary::class);
        $courts = Auth::user()->isAdmin()
            ? CourtList::all()
            : CourtList::where('chamber_id', Auth::user()->chamber_id)->get();
        return view('cases.create', compact('courts'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', CaseDiary::class);

        // Validate the request
        
        $validated = $request->validate([
            'case_number' => 'required|string',
            'court_id' => 'required|exists:court_lists,id',
            'plaintiff_name' => 'required|string',
            'defendant_name' => 'required|string',
            'client_mobile' => 'required|numeric|digits:11',//max 11 digits
            'lawyer_side' => 'required|string',
            
            'details' => 'nullable|string',

            // date model related fields
            'next_date' => 'required|date',
            'short_order' => 'required|string',
            'comments' => 'nullable|string',
        ]);

        $court = CourtList::findOrFail($validated['court_id']);
        if (!Auth::user()->isAdmin() && $court->chamber_id !== Auth::user()->chamber_id) {
            abort(403, 'This action is unauthorized.');
        }

        $validated['chamber_id'] = Auth::user()->chamber_id;
        $validated['created_by'] = Auth::id();
        
        // Create the case diary entry and store the case_id in a variable to use for date entry. We can use insertGetId as well.
        $caseDiary = CaseDiary::create($validated);
        // Create the initial date entry
        $dateEntry = new Date();
        $dateEntry->case_id = $caseDiary->id;
        $dateEntry->next_date = $validated['next_date'];
        $dateEntry->short_order = $validated['short_order'];
        $dateEntry->comments = $validated['comments'] ?? '';
        $dateEntry->updated_by = Auth::id();
        $dateEntry->chamber_id = Auth::user()->chamber_id;
        $dateEntry->save();

            Toastr::success('Case created successfully.', 'Success');
        return redirect()->route('cases.index')->with('success', 'Case created successfully.');
    }

    public function show(CaseDiary $caseDiary)
    {
        
        $this->authorize('view', $caseDiary);
        
        $dates = $caseDiary->dates()->orderBy('next_date', 'desc')->get();

       
        
        return view('cases.show', compact('caseDiary', 'dates'));
    }

   

public function editDate(\App\Models\Date $date)
{
    // Authorize using the parent case
    $this->authorize('update', $date->caseDiary);

 
    return view('cases.date-edit', compact('date'));
}


public function editedDateUpdate(Request $request, Date $date)
{
    // Authorize using the parent case
    $this->authorize('update', $date->caseDiary);

  
    $validated = $request->validate([
        'next_date' => 'required|date',
        'short_order' => 'required|string',
        'comments' => 'nullable|string',
    ]);
    

    $date->update($validated);

        Toastr::success('Date updated successfully.', 'Success');
    return redirect()->route('dashboard')->with('success', 'Date updated successfully.');
}


    public function edit(CaseDiary $caseDiary)
    {
        $this->authorize('update', $caseDiary);
        $courts = Auth::user()->isAdmin()
            ? CourtList::all()
            : CourtList::where('chamber_id', Auth::user()->chamber_id)->get();
        return view('cases.edit', compact('caseDiary', 'courts'));
    }

    public function update(Request $request, CaseDiary $caseDiary)
    {
        
        $this->authorize('update', $caseDiary);
 
        $validated = $request->validate([
            'case_number' => 'required|string',
            'court_id' => 'required|exists:court_lists,id',
            'plaintiff_name' => 'required|string',
            'defendant_name' => 'required|string',
            'client_mobile' => 'required|numeric|digits:11',//max 11 digits
            'lawyer_side' => 'required|string',
            'details' => 'nullable|string', 
        ]);
 
        
        $court = CourtList::findOrFail($validated['court_id']);
        if (!Auth::user()->isAdmin() && $court->chamber_id !== Auth::user()->chamber_id) {
            abort(403, 'This action is unauthorized.');
        }

        $caseDiary->update($validated);
            Toastr::success('Case updated successfully.', 'Success');

        return redirect()->route('cases.index')->with('success', 'Case updated successfully.');
    }


    public function nextDateCreate(CaseDiary $caseDiary)
    {
        $this->authorize('update', $caseDiary);

    

        return view('cases.next-date-create', compact('caseDiary'));
    }

    public function nextDateStore(Request $request, CaseDiary $caseDiary)
    {
        $this->authorize('update', $caseDiary);

        $validated = $request->validate([
            'next_date' => 'required|date',
            'short_order' => 'required|string',
            'comments' => 'nullable|string',
        ]);

      
        $dateEntry = new Date();
        $dateEntry->case_id = $caseDiary->id;
        $dateEntry->next_date = $validated['next_date'];
        $dateEntry->short_order = $validated['short_order'];
        $dateEntry->comments = $validated['comments'] ?? '';
        $dateEntry->updated_by = Auth::id();
        $dateEntry->chamber_id = Auth::user()->chamber_id;
        $dateEntry->save();

         Toastr::success('Next date added successfully.', 'Success');

        return redirect()->route('cases.show', $caseDiary->id)->with('success', 'Next date added successfully.');
    }

    public function destroy(CaseDiary $caseDiary)
    {
        $this->authorize('delete', $caseDiary);
        $caseDiary->delete();
            Toastr::success('Case deleted successfully.', 'Success');
        return redirect()->route('cases.index')->with('success', 'Case deleted successfully.');
    }

    public function exportPdf(Request $request)
    {
        $cases = CaseDiary::query();

        if (!Auth::user()->isAdmin()) {
            $cases->where('chamber_id', Auth::user()->chamber_id);
        }

        $query = $request->input('query');
        $date = $request->input('date');

        if ($query) {
            $cases->where(function ($q) use ($query) {
                $q->where('case_number', 'like', "%{$query}%")
                    ->orWhereHas('court', function ($courtQuery) use ($query) {
                        $courtQuery->where('court_name', 'like', "%{$query}%");
                    })
                    ->orWhere('plaintiff_name', 'like', "%{$query}%")
                    ->orWhere('defendant_name', 'like', "%{$query}%")
                    ->orWhere('lawyer_side', 'like', "%{$query}%")
                    ->orWhere('client_mobile', 'like', "%{$query}%")
                    ->orWhere('short_order', 'like', "%{$query}%")
                    ->orWhere('details', 'like', "%{$query}%");
            });
        }
        
        if ($date) {
            $cases->whereDate('next_date', $date);
        }

        $filteredCases = $cases->get();

        $pdf = Pdf::loadView('cases.pdf-export', compact('filteredCases'));
        return $pdf->download('case_diary.pdf');
    }

    public function generateDocx(Request $request, CaseDiary $caseDiary)
{
     
     
    
    $this->authorize('view', $caseDiary);

    $application_type = $request->applications;

    if($application_type == 'attendance'){
         $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(storage_path('app/templates/hazira.docx'));
        
    }else{
$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(storage_path('app/templates/time_petition.docx'));   

 }

 
    $templateProcessor->setValue('case_number', $caseDiary->case_number);
    
    $templateProcessor->setValue('court_name', $caseDiary->court->court_name);
    $templateProcessor->setValue('plaintiff_name', $caseDiary->plaintiff_name);
    $templateProcessor->setValue('defendant_name', $caseDiary->defendant_name);
    $templateProcessor->setValue('lawyer_side', $caseDiary->lawyer_side === 'Plaintiff' ? 'বাদী' : 'বিবাদী');


    $templateProcessor->setValue('short_order', $request->short_order);
  


    $filename = $application_type .'.docx';
    $filePath = storage_path('app/public/' . $filename);
    $templateProcessor->saveAs($filePath);

    return response()->file($filePath, [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'Content-Disposition' => 'inline; filename="'.$filename.'"',
    ]);
}

    public function addComment(Request $request, CaseDiary $caseDiary)
    {
        $this->authorize('view', $caseDiary);

        $request->validate([
            'comment_text' => 'required|string',
        ]);

        $caseDiary->comments()->create([
            'user_id' => Auth::id(),
            'comment_text' => $request->comment_text,
        ]);

        return back()->with('success', 'Comment added successfully.');
    }

}
