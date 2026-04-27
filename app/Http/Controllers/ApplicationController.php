<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Course;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $applications = Auth::user()
            ->application()
            ->with(["course"])
            ->latest()
            ->paginate(10);
        return view("application.index", compact("applications"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::all();
        return view("application.create", compact("courses"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "course_id" => ["required", "exists:courses,id"],
            "start_date" => ["required", "date", "after:today"],
            "payment_method" => [
                "required",
                "string",
                Rule::in(["cash", "transfer"]),
            ],
        ]);

        $existingApplication = Auth::user()
            ->application()
            ->where("course_id", $validated["course_id"])
            ->whereIn("status", ["new", "in_progress"])
            ->first();

        if ($existingApplication) {
            return back()
                ->withErrors(["course_id" => "Уже есть"])
                ->withInput();
        }

        Auth::user()->application()->create($validated);
        return back()->with("success", "успешно");
    }

    public function updateComment(Request $request, Application $application)
    {
        if (!$application->canAddComment()) {
            return back()->withErrors("error", "невозможно");
        }
        $application->update(["comment" => $request->comment]);
        return back()->with("success", "успешно");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        //
    }
}
