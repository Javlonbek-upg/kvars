<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

/** POST /lead — validate, store in the `leads` table, notify Telegram + e-mail. Returns JSON for site.js. */
class LeadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $fail = fn (int $code, string $error) => response()->json(['ok' => false, 'error' => $error], $code);

        // Honeypot: bots fill every field. Pretend success.
        if (trim($this->str($request, 'website')) !== '') {
            return response()->json(['ok' => true]);
        }

        $clean = fn (string $key, int $max) => mb_substr(trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $this->str($request, $key))), 0, $max);
        $lang = $this->str($request, 'lang');
        $lead = [
            'lang' => in_array($lang, config('site.langs'), true) ? $lang : '',
            'product' => $clean('product', 120),
            'volume' => $clean('volume', 20),
            'city' => $clean('city', 120),
            'name' => $clean('name', 80),
            'company' => $clean('company', 120),
            'phone' => $clean('phone', 20),
            'regular' => $request->boolean('regular'),
            'comment' => mb_substr(trim($this->str($request, 'comment')), 0, 1000),
            'page' => $clean('page', 300),
            'ip' => (string) $request->ip(),
        ];

        $digits = preg_replace('/\D+/', '', $lead['phone']);
        if ($lead['name'] === '') {
            return $fail(422, 'name');
        }
        if (strlen($digits) < 9 || strlen($digits) > 15) {
            return $fail(422, 'phone');
        }
        if (strlen($digits) === 9) {
            $digits = '998'.$digits;   // local number without country code
        }
        $lead['phone'] = '+'.$digits;

        // Rate limit: 5 requests / 10 min per IP.
        $key = 'lead:'.sha1($lead['ip']);
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return $fail(429, 'rate');
        }
        RateLimiter::hit($key, 600);

        // Store first — notifications may fail, the lead must not be lost.
        try {
            $lead = Lead::create($lead);
        } catch (Throwable $e) {
            report($e);

            return $fail(500, 'storage');
        }

        $this->notify($lead);

        return response()->json(['ok' => true]);
    }

    private function notify(Lead $lead): void
    {
        $text = "🟠 Новая заявка — meritkvars.uz\n"
            ."Продукт: {$lead->product}\nОбъём: {$lead->volume} т\nГород: {$lead->city}\n"
            ."Имя: {$lead->name}\nКомпания: {$lead->company}\nТелефон: {$lead->phone}\n"
            .'Регулярно: '.($lead->regular ? 'yes' : 'no')."\nКомментарий: {$lead->comment}\n"
            ."Язык: {$lead->lang} · {$lead->page}";

        $token = config('site.telegram_token');
        $chat = config('site.telegram_chat_id');
        if ($token && $chat) {
            try {
                Http::asForm()->timeout(8)->post("https://api.telegram.org/bot$token/sendMessage", [
                    'chat_id' => $chat,
                    'text' => $text,
                    'disable_web_page_preview' => 'true',
                ]);
            } catch (Throwable $e) {
                report($e);
            }
        }

        if ($to = config('site.lead_email')) {
            try {
                Mail::raw($text, fn ($m) => $m->to($to)->subject('Заявка с сайта: '.$lead->name));
            } catch (Throwable $e) {
                report($e);
            }
        }
    }

    /** A form field as a string; arrays and missing fields become ''. */
    private function str(Request $request, string $key): string
    {
        $value = $request->input($key);

        return is_scalar($value) ? (string) $value : '';
    }
}
