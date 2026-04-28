<?php

namespace App\Http\Controllers;

use App\Models\Scorename;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword', '');

        $query = Scorename::query();

        if ($keyword !== '') {
            $query->where('name', 'like', "%{$keyword}%");
        }

        $scores = $query->paginate(8);

        return view('scores.index', compact('scores', 'keyword'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string',
            'score' => 'required|numeric',
        ]);

        Scorename::create($validated);

        return redirect()->route('scores.index');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'score' => 'required|numeric',
        ]);

        $score = Scorename::findOrFail($id);
        $score->update($validated);

        return redirect()->route('scores.index');
    }

    public function destroy($id)
    {
        Scorename::findOrFail($id)->delete();

        return redirect()->route('scores.index');
    }
}
