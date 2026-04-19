<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HoneypotMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Название скрытого поля (можно изменить)
        $honeypotField = 'website_url';
        
        // Если поле заполнено — это бот
        if ($request->has($honeypotField) && !empty($request->input($honeypotField))) {
            // Можно залогировать попытку бота
            \Log::warning('Honeypot triggered', [
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
                'user_agent' => $request->userAgent()
            ]);
            
            // Возвращаем ошибку или редирект
            abort(403, 'Обнаружена автоматическая отправка формы');
        }
        
        // Проверка времени заполнения формы (опционально)
        $formStartTime = $request->input('form_start_time');
        if ($formStartTime) {
            $timeSpent = time() - $formStartTime;
            // Если форма отправлена быстрее 3 секунд — это бот
            if ($timeSpent < 3) {
                \Log::warning('Form filled too fast', [
                    'ip' => $request->ip(),
                    'time_spent' => $timeSpent
                ]);
                abort(403, 'Слишком быстрая отправка формы');
            }
        }
        
        return $next($request);
    }
}