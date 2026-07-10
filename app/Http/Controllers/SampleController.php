<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Audio\Synth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class SampleController extends Controller
{
    public function __construct(private readonly Synth $synth)
    {
    }

    /**
     * List every sample the PHP synthesizer can render.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'engine' => 'app/Audio/Synth.php — pure PHP waveform synthesis',
            'sample_rate' => Synth::SAMPLE_RATE,
            'samples' => Synth::names(),
        ]);
    }

    /**
     * Render a sample to WAV, synthesized on the fly by PHP.
     */
    public function show(string $name): Response
    {
        abort_unless(in_array($name, Synth::names(), true), 404);

        return response($this->synth->render($name), 200, [
            'Content-Type' => 'audio/wav',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
