<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Services\StoryGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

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
            'length' => ['required','string','in:microcuento,muycorto,corto,mediano,largo,larguisimo'],
            'generate_image' => ['nullable','in:1'],
            'crypto_uri' => ['nullable','string','max:255'],
            'include_qr' => ['nullable','in:1'],
            'generate_pdf' => ['nullable','in:1'],
        ]);
        $user = Auth::user();

        // Enforce Pro rules: only microcuento and muycorto are free
        $proLengths = ['corto','mediano','largo','larguisimo'];
        if (in_array($validated['length'], $proLengths) && !$user->is_pro) {
            return back()->with('status','La longitud seleccionada es Pro. Actualiza tu cuenta para usarla.');
        }
        if (!empty($validated['generate_pdf']) && !$user->is_pro) {
            return back()->with('status','Generar PDF es una función Pro.');
        }
        $result = $service->generate($user, $validated);

        // Si se solicito generar imagen (y es Pro), intentar generar
        if (!empty($validated['generate_image'])) {
            if (!$user->is_pro) {
                return back()->with('status','Generar imagen es una función Pro.');
            }
            $image = $service->generateImage($result['content'], $result['metadata']['profile_used'] ?? []);
            $result['metadata']['image'] = $image;
        }

        $title = $service->generateTitle($result['content'], $result['metadata']['profile_used'] ?? []);

        $story = Story::create([
            'user_id' => $user->id,
            'title' => $title,
            'content' => $result['content'],
            'genre' => $validated['genre'],
            'tone' => $validated['tone'],
            'length' => $validated['length'],
            'metadata' => [
                'questions' => $result['questions'],
                'profile_used' => $result['metadata']['profile_used'],
                'prompt' => $result['metadata']['prompt'],
                'image' => $result['metadata']['image'] ?? null,
                'include_qr' => !empty($validated['include_qr']),
                'crypto_uri' => $validated['crypto_uri'] ?? null,
                'generated_pdf' => !empty($validated['generate_pdf']),
            ]
        ]);

        // If PDF requested and user is pro, redirect to download route (attempt)
        if (!empty($validated['generate_pdf']) && $user->is_pro) {
            return redirect()->route('stories.pdf', $story);
        }

        return redirect()->route('stories.show', $story);
    }

    public function pdf(Story $story)
    {
        $this->authorizeOwnership($story);
        $user = Auth::user();
        if (!$user->is_pro) {
            return back()->with('status','PDF es una función Pro.');
        }

        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('story.pdf', compact('story'));
            $pdf->setPaper('a4', 'portrait');
            $pdf->setOption('isRemoteEnabled', true);
            $pdf->setOption('isHtml5ParserEnabled', true);
            
            $filename = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '-', $story->title ?? 'cuento');
            return $pdf->download($filename . '.pdf');
        } catch (\Throwable $e) {
            Log::error('PDF generation error: ' . $e->getMessage());
            return back()->with('status','Error generando PDF: '.$e->getMessage());
        }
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
