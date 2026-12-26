<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\Vote;
use App\Models\PromoBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SurveyController extends Controller
{
    public function index()
    {
        $surveys = Survey::withCount('votes')->get();
        $totalVotes = Vote::count();
        $sudahVote = Auth::check() ? Vote::where('user_id', Auth::id())->exists() : false;
        $promoBanners = PromoBanner::all();

        $surveyBanner = $promoBanners->where('posisi', 'survei')->first();

        return view('survei.index', compact('surveys', 'totalVotes', 'sudahVote','surveyBanner'));
    }

    public function vote(Survey $survey)
    {
        $sudahVote = Vote::where('user_id', Auth::id())->exists();
        if ($sudahVote) {
            return back()->with('error', 'Anda hanya bisa voting sekali ya!');
        }

        Vote::create([
            'survey_id' => $survey->id,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Terima kasih sudah berpartisipasi dalam voting!');
    }

    public function view()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $surveys = Survey::withCount('votes')->get();
        return view('dashboard-editView.Survei.listSurvei', compact('surveys'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $data = $request->validate(['nama_trend' => 'required|string|max:100']);
        Survey::create($data);
        return back()->with('success', 'Opsi survei ditambahkan.');
    }

    public function destroy(Survey $survey)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $survey->delete();
        return back()->with('success', 'Opsi survei dihapus.');
    }
}