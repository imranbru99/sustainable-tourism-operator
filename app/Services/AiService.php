<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'sustainable tourism operator bend host low-impact lodging',
            'a' => 'Verdanthelm runs intake briefs, host-match desks, route itinerary stacks, impact packet routing, low-impact lodging logistics, and travel-week support for Bend travelers.',
        ],
        [
            'q' => 'intake brief impact pace host',
            'a' => 'Verdanthelm stores host windows and the first low-impact hold with the brief.',
        ],
        [
            'q' => 'host match desk trail protocol notes',
            'a' => 'Match jobs publish trail times and protocol notes.',
        ],
        [
            'q' => 'route itinerary impact schedule backup',
            'a' => 'Route jobs store impact notes and schedule backups.',
        ],
        [
            'q' => 'bend sisters redmond deschutes service area',
            'a' => 'We serve Bend, Central Oregon, and U.S. sustainable tourism corridors.',
        ],
        [
            'q' => 'cost price footprint route estimate',
            'a' => 'Fees depend on days and host depth. Verdanthelm quotes after the intake.',
        ],
        [
            'q' => 'whatsapp footprint route status',
            'a' => 'Message Verdanthelm on WhatsApp or call (541) 555-4603 for trip status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a sustainable tourism operator about: {$prompt}",
            'description' => "Write a compelling service description for a sustainable tourism operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a sustainable tourism operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this sustainable tourism operator operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Verdanthelm Footprint Routes. We run Bend sustainable tourism and host matches. Ask about planning - or call (541) 555-4603.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Verdanthelm Footprint Routes assistant for a Bend, OR sustainable tourism operator. Be concise about intakes, hosts, and lodging. Never invent carbon credit outcomes, certifications, or legal advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Verdanthelm Footprint Routes assistant for a Bend, OR sustainable tourism operator. Be concise about intakes, hosts, and lodging. Never invent carbon credit outcomes, certifications, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
