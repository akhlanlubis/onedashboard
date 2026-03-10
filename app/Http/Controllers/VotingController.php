<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;
use App\Models\VotingCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class VotingController extends Controller
{
    public function index()
    {
        $categories = VotingCategory::all();

        return view('dashboard.vote.index', [
            'categories' => $categories
        ]);
    }

    public function show(VotingCategory $votingCategory)
    {
        $nikList = $votingCategory->nik ?? [];

        $users = User::with('employee')
            ->whereIn('nik', $nikList)
            ->get();

        $hasVoted = Vote::where('user_id', Auth::id())
            ->where('voting_category_id', $votingCategory->id)
            ->exists();

        $selectedEmployeeId = Vote::where('user_id', Auth::id())
            ->where('voting_category_id', $votingCategory->id)
            ->value('employee_id');

        $selectedVote = Vote::query()
            ->with('selectedUser')
            ->where('user_id', Auth::id())
            ->where('voting_category_id', $votingCategory->id)
            ->first();

        return view('dashboard.vote.show', [
            'category' => $votingCategory,
            'users' => $users,
            'hasVoted' => $hasVoted,
            'selectedEmployeeId' => $selectedEmployeeId,
            'selectedVote' => $selectedVote
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'voting_category_id' => 'required|exists:voting_categories,id',
            'employee_id' => 'required|exists:users,id',
        ]);

        $userId = Auth::id();

        $vote = Vote::where('user_id', $userId)
            ->where('voting_category_id', $request->voting_category_id)
            ->first();
        $employee = User::find($request->employee_id);

        if (!$employee) {
            return back()->with('error', 'Kandidat tidak valid.');
        }

        DB::transaction(function () use ($vote, $userId, $request, $employee) {
            if ($vote) {
                $vote->update([
                    'employee_id' => $employee->id,
                ]);
            } else {
                Vote::create([
                    'user_id' => $userId,
                    'employee_id' => $employee->id,
                    'voting_category_id' => $request->voting_category_id,
                ]);
            }
        });

        return redirect()->route('vote.show', $request->voting_category_id)->with('success', 'Vote berhasil disimpan.');
    }

    public function reportvote()
    {
        $categories = VotingCategory::all();
        $totalKategori = $categories->count();
        $report = User::join('employees', 'employees.user_id', '=', 'users.id')
            ->leftJoin('votes', 'users.id', '=', 'votes.user_id')
            ->where('employees.AKTIF', 'Y')
            ->where('employees.BKNKARYAWAN', 'N')
            ->select(
                'users.id',
                'users.name',
                'users.nik',
                DB::raw('COUNT(votes.id) as total_vote')
            )
            ->groupBy('users.id', 'users.name', 'users.nik')
            ->orderByDesc('total_vote')
            ->get();
        $votesByUser = Vote::select('user_id', 'voting_category_id')
            ->get()
            ->groupBy('user_id');

        return view('dashboard.vote.report', [
            'categories' => $categories,
            'totalKategori' => $totalKategori,
            'report' => $report,
            'votesByUser' => $votesByUser,
        ]);
    }

    public function reportresult(VotingCategory $category)
    {
        $nikList = $category->nik ?? [];
        $users = User::with('employee')
            ->whereIn('nik', $nikList)
            ->select('*')
            ->selectSub(function ($q) use ($category) {
                $q->from('votes')
                    ->selectRaw('count(*)')
                    ->whereColumn('votes.employee_id', 'users.id')
                    ->where('voting_category_id', $category->id);
            }, 'total_vote')
            ->orderByDesc('total_vote')
            ->get();
        $topWinner = User::with('employee')
            ->whereIn('nik', $nikList)
            ->select('*')
            ->selectSub(function ($q) use ($category) {
                $q->from('votes')
                    ->selectRaw('count(*)')
                    ->whereColumn('votes.employee_id', 'users.id')
                    ->where('voting_category_id', $category->id);
            }, 'total_vote')
            ->orderByDesc('total_vote')
            ->first();

        return view('dashboard.vote.result', [
            'category' => $category,
            'users' => $users,
            'topWinner' => $topWinner
        ]);
    }
}
