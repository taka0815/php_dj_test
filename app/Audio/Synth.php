<?php

declare(strict_types=1);

namespace App\Audio;

/**
 * Pure-PHP audio synthesizer.
 *
 * Every sample the DJ decks play is rendered here, on the server,
 * with nothing but PHP math — inspired by Marcel Pociot's
 * "Making Music with PHP" talk at Laravel Live Japan 2026.
 */
class Synth
{
    public const SAMPLE_RATE = 44100;

    /**
     * Render a named sample to a WAV binary string.
     *
     * @throws \InvalidArgumentException for unknown sample names
     */
    public function render(string $name): string
    {
        $samples = match ($name) {
            'kick' => $this->kick(),
            'snare' => $this->snare(),
            'hihat' => $this->hihat(0.05),
            'openhat' => $this->hihat(0.30),
            'clap' => $this->clap(),
            'bass-c' => $this->bass(65.41),   // C2
            'bass-eb' => $this->bass(77.78),  // Eb2
            'bass-f' => $this->bass(87.31),   // F2
            'bass-g' => $this->bass(98.00),   // G2
            'stab-c' => $this->stab([261.63, 311.13, 392.00]),        // Cm
            'stab-f' => $this->stab([349.23, 415.30, 523.25]),        // Fm
            'stab-g' => $this->stab([392.00, 466.16, 587.33]),        // Gm
            'stab-bb' => $this->stab([233.08, 293.66, 349.23]),       // Bb
            'ride' => $this->ride(),
            'tom' => $this->tom(),
            default => throw new \InvalidArgumentException("Unknown sample: {$name}"),
        };

        return $this->toWav($samples);
    }

    /** @return list<string> */
    public static function names(): array
    {
        return [
            'kick', 'snare', 'hihat', 'openhat', 'clap',
            'bass-c', 'bass-eb', 'bass-f', 'bass-g',
            'stab-c', 'stab-f', 'stab-g', 'stab-bb',
            'ride', 'tom',
        ];
    }

    /**
     * 909-style kick: a sine wave whose pitch sweeps down fast,
     * with a click transient and an exponential amplitude decay.
     *
     * @return list<float>
     */
    private function kick(): array
    {
        $length = (int) (self::SAMPLE_RATE * 0.45);
        $out = [];
        $phase = 0.0;

        for ($i = 0; $i < $length; $i++) {
            $t = $i / self::SAMPLE_RATE;
            $freq = 48 + 180 * exp(-$t * 32);      // pitch sweep 228Hz -> 48Hz
            $phase += 2 * M_PI * $freq / self::SAMPLE_RATE;
            $env = exp(-$t * 9);
            $click = $t < 0.004 ? (1 - $t / 0.004) * 0.5 * $this->noise() : 0.0;
            $out[] = (sin($phase) * $env + $click) * 0.95;
        }

        return $out;
    }

    /** @return list<float> */
    private function snare(): array
    {
        $length = (int) (self::SAMPLE_RATE * 0.25);
        $out = [];

        for ($i = 0; $i < $length; $i++) {
            $t = $i / self::SAMPLE_RATE;
            $tone = sin(2 * M_PI * 185 * $t) * exp(-$t * 30) * 0.5;
            $rattle = $this->noise() * exp(-$t * 18) * 0.6;
            $out[] = ($tone + $rattle) * 0.9;
        }

        return $out;
    }

    /**
     * Hi-hat: filtered noise. $decay controls closed vs. open feel.
     *
     * @return list<float>
     */
    private function hihat(float $decay): array
    {
        $length = (int) (self::SAMPLE_RATE * max($decay * 2.5, 0.08));
        $out = [];
        $prev = 0.0;

        for ($i = 0; $i < $length; $i++) {
            $t = $i / self::SAMPLE_RATE;
            $n = $this->noise();
            // crude one-pole high-pass to make the noise metallic
            $hp = $n - $prev * 0.7;
            $prev = $n;
            $out[] = $hp * exp(-$t / $decay * 4.5) * 0.55;
        }

        return $out;
    }

    /**
     * Clap: three short noise bursts a few ms apart, then a tail.
     *
     * @return list<float>
     */
    private function clap(): array
    {
        $length = (int) (self::SAMPLE_RATE * 0.30);
        $out = array_fill(0, $length, 0.0);
        $burstOffsets = [0.0, 0.012, 0.026];

        foreach ($burstOffsets as $offset) {
            $start = (int) ($offset * self::SAMPLE_RATE);
            for ($i = $start; $i < $length; $i++) {
                $t = ($i - $start) / self::SAMPLE_RATE;
                $out[$i] += $this->noise() * exp(-$t * 60) * 0.45;
            }
        }

        // reverb-ish tail from the last burst
        $tailStart = (int) (0.026 * self::SAMPLE_RATE);
        for ($i = $tailStart; $i < $length; $i++) {
            $t = ($i - $tailStart) / self::SAMPLE_RATE;
            $out[$i] += $this->noise() * exp(-$t * 14) * 0.25;
            $out[$i] = max(-1.0, min(1.0, $out[$i]));
        }

        return $out;
    }

    /**
     * Acid-flavoured bass: detuned saws through an amplitude envelope.
     *
     * @return list<float>
     */
    private function bass(float $freq): array
    {
        $length = (int) (self::SAMPLE_RATE * 0.35);
        $out = [];

        for ($i = 0; $i < $length; $i++) {
            $t = $i / self::SAMPLE_RATE;
            $saw1 = $this->saw($freq, $t);
            $saw2 = $this->saw($freq * 1.005, $t);
            $sub = sin(2 * M_PI * $freq * 0.5 * $t) * 0.4;
            $env = min($t / 0.005, 1.0) * exp(-$t * 8);
            $out[] = ($saw1 * 0.35 + $saw2 * 0.35 + $sub) * $env * 0.9;
        }

        return $out;
    }

    /**
     * Chord stab: a few saw voices, short and punchy.
     *
     * @param list<float> $freqs
     * @return list<float>
     */
    private function stab(array $freqs): array
    {
        $length = (int) (self::SAMPLE_RATE * 0.40);
        $out = [];
        $voiceGain = 0.9 / count($freqs);

        for ($i = 0; $i < $length; $i++) {
            $t = $i / self::SAMPLE_RATE;
            $sum = 0.0;
            foreach ($freqs as $f) {
                $sum += $this->saw($f, $t) + $this->saw($f * 1.004, $t) * 0.6;
            }
            $env = min($t / 0.004, 1.0) * exp(-$t * 10);
            $out[] = $sum * $voiceGain * $env * 0.7;
        }

        return $out;
    }

    /** @return list<float> */
    private function ride(): array
    {
        $length = (int) (self::SAMPLE_RATE * 0.8);
        $out = [];
        $partials = [523.25, 1244.51, 1661.22, 2489.02, 3322.44];

        for ($i = 0; $i < $length; $i++) {
            $t = $i / self::SAMPLE_RATE;
            $sum = 0.0;
            foreach ($partials as $k => $f) {
                $sum += sin(2 * M_PI * $f * $t + $k) / ($k + 1);
            }
            $shimmer = $this->noise() * 0.15;
            $out[] = ($sum * 0.2 + $shimmer) * exp(-$t * 4) * 0.5;
        }

        return $out;
    }

    /** @return list<float> */
    private function tom(): array
    {
        $length = (int) (self::SAMPLE_RATE * 0.35);
        $out = [];
        $phase = 0.0;

        for ($i = 0; $i < $length; $i++) {
            $t = $i / self::SAMPLE_RATE;
            $freq = 110 + 120 * exp(-$t * 20);
            $phase += 2 * M_PI * $freq / self::SAMPLE_RATE;
            $out[] = sin($phase) * exp(-$t * 10) * 0.85;
        }

        return $out;
    }

    private function saw(float $freq, float $t): float
    {
        $cycle = $freq * $t;
        return 2.0 * ($cycle - floor($cycle + 0.5));
    }

    private function noise(): float
    {
        return mt_rand(-10000, 10000) / 10000;
    }

    /**
     * Pack float samples [-1, 1] into a 16-bit mono PCM WAV file.
     *
     * @param list<float> $samples
     */
    private function toWav(array $samples): string
    {
        $pcm = '';
        foreach ($samples as $s) {
            $pcm .= pack('v', (int) (max(-1.0, min(1.0, $s)) * 32767) & 0xFFFF);
        }

        $dataSize = strlen($pcm);
        $byteRate = self::SAMPLE_RATE * 2; // mono, 16-bit

        return 'RIFF'
            . pack('V', 36 + $dataSize)
            . 'WAVE'
            . 'fmt '
            . pack('V', 16)          // fmt chunk size
            . pack('v', 1)           // PCM
            . pack('v', 1)           // mono
            . pack('V', self::SAMPLE_RATE)
            . pack('V', $byteRate)
            . pack('v', 2)           // block align
            . pack('v', 16)          // bits per sample
            . 'data'
            . pack('V', $dataSize)
            . $pcm;
    }
}
