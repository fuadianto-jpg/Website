<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    private function authorizeAccess(): void
    {
        abort_unless(auth()->user()->hasAnyRole(['Superadmin', 'Admin Website']), 403);
    }

    public function edit()
    {
        $this->authorizeAccess();
        return view('admin.team', ['team' => team_members()]);
    }

    public function update(Request $request)
    {
        $this->authorizeAccess();
        $team = team_members();
        $data = $request->validate([
            'team' => ['required', 'array', 'size:'.count($team)],
            'team.*.name' => 'required|string|max:120',
            'team.*.position' => 'nullable|string|max:120',
        ]);
        abort_unless(array_keys($data['team']) === array_keys($team), 422);
        foreach ($team as $index => &$member) {
            $member['name'] = $data['team'][$index]['name'];
            $member['position'] = $data['team'][$index]['position'] ?? '';
        }
        $saved = Storage::disk('local')->put('website-content/team.json', json_encode($team, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        if (! $saved) return back()->withErrors(['team' => 'The team information could not be saved.'])->withInput();
        return back()->with('success', 'Team information saved.');
    }
}
