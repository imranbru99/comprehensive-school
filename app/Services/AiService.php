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
            'q' => 'comprehensive school manchester pathways',
            'a' => 'Fairmeadow Comprehensive offers mixed-ability pathways across Manchester and Hillsborough County.',
        ],
        [
            'q' => 'learning support inclusion blocks',
            'a' => 'Learning support tracks access plans and review dates on student profiles.',
        ],
        [
            'q' => 'athletics registration physical forms',
            'a' => 'Athletics desks log physicals, fees, and uniforms on the ERP.',
        ],
        [
            'q' => 'counseling wellness college career',
            'a' => 'Counseling handles wellness, college, and career with guardian alerts.',
        ],
        [
            'q' => 'community events concerts service days',
            'a' => 'Community events cover concerts, service days, and forums with RSVPs.',
        ],
        [
            'q' => 'annual enrollment activity fees',
            'a' => 'Enrollment and activity fees itemize with tax at 0.00.',
        ],
        [
            'q' => 'nashua bedford hooksett area',
            'a' => 'We serve Manchester, Nashua, Bedford, Hooksett, and nearby county.',
        ],
        [
            'q' => 'whatsapp book campus forum',
            'a' => 'Message Fairmeadow on WhatsApp or call (603) 555-4402 to book a campus forum.',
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
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Fairmeadow Comprehensive. We help Manchester families with pathways, learning support, athletics, and counseling. Ask about a forum — or call (603) 555-4402.';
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
                        'content' => 'You are the Fairmeadow Comprehensive assistant for a Manchester, NH mixed-ability campus. Be concise about pathways, support, athletics, counseling, and events. Never invent guaranteed placement outcomes.',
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
                            ['text' => "You are the Fairmeadow Comprehensive assistant for a Manchester, NH mixed-ability campus. Be concise about pathways, support, athletics, counseling, and events. Never invent guaranteed placement outcomes.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
