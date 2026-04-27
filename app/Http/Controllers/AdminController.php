<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function dashboard(Request $request)
    {
        $query = Application::with(["course", "user"]);
        if ($request->filled("status")) {
            $query = $query->where("status", $request->status);
        }
        $applications = $query->latest()->paginate(10);
        return view("admin.dashboard", compact("applications"));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            "status" => [
                "required",
                Rule::in(["new", "in_progress", "completed"]),
            ],
        ]);
        $application->update(["status" => $request->status]);
        return back()->with("success", "успешно");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
