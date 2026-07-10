<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Audio\Synth;
use Tests\TestCase;

class DjSiteTest extends TestCase
{
    public function test_top_page_renders_the_dj_console(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('PHP', false);
        $response->assertSee('DECK A', false);
        $response->assertSee('DECK B', false);
        $response->assertSee('Laravel Live Japan', false);
    }

    public function test_sample_index_lists_every_synth_sample(): void
    {
        $response = $this->get('/api/samples');

        $response->assertOk();
        $response->assertJsonPath('sample_rate', Synth::SAMPLE_RATE);
        $this->assertSame(Synth::names(), $response->json('samples'));
    }

    public function test_every_sample_renders_a_valid_wav_file(): void
    {
        foreach (Synth::names() as $name) {
            $response = $this->get("/api/sample/{$name}");

            $response->assertOk();
            $response->assertHeader('Content-Type', 'audio/wav');

            $wav = $response->getContent();
            $this->assertStringStartsWith('RIFF', $wav, "sample {$name}");
            $this->assertSame('WAVE', substr($wav, 8, 4), "sample {$name}");

            // declared data size must match the actual payload
            $declared = unpack('V', substr($wav, 40, 4))[1];
            $this->assertSame(strlen($wav) - 44, $declared, "sample {$name}");
        }
    }

    public function test_unknown_sample_returns_404(): void
    {
        $this->get('/api/sample/theremin')->assertNotFound();
    }
}
