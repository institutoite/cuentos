<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Services\StoryGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoryController extends Controller
{
    public function index()
    {
        $stories = Story::where('user_id', Auth::id())->latest()->paginate(10);
        return view('story.index', compact('stories'));
    }

    public function create()
    {
        return view('story.create');
    }

    public function generate(Request $request, StoryGeneratorService $service)
    {
        $validated = $request->validate([
            'genre' => ['required','string'],
            'tone' => ['required','string'],
            'length' => ['required','string','in:corto,medio,largo,larguisimo'],
        ]);
        $user = Auth::user();
        $result = $service->generate($user, $validated);

        $story = Story::create([
            'user_id' => $user->id,
            'title' => 'Cuento de '.$user->nombre_nino ?? 'Cuento',
            'content' => $result['content'],
            'genre' => $validated['genre'],
            'tone' => $validated['tone'],
            'length' => $validated['length'],
            'metadata' => [
                'questions' => $result['questions'],
                'profile_used' => $result['metadata']['profile_used'],
                'prompt' => $result['metadata']['prompt'],
            ]
        ]);

        return redirect()->route('stories.show', $story);
    }

    public function show(Story $story)
    {
        $this->authorizeOwnership($story);
        $questions = $story->metadata['questions'] ?? [];
        return view('story.show', compact('story','questions'));
    }

    public function toggleFavorite(Story $story)
    {
        $this->authorizeOwnership($story);
        $story->is_favorite = !$story->is_favorite;
        $story->save();
        return back()->with('status','Favorito actualizado');
    }

    protected function authorizeOwnership(Story $story): void
    {
        abort_unless($story->user_id === Auth::id(), 403);
    }
}
