<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HaoCatCaptcha
{
    // Массив вопросов и ответов
    private $questions = [
        [
            'question' => 'Как звали кота Хао?',
            'answers' => ['Матамун', 'Matamun']
        ],
        [
            'question' => 'Как звали кошку и кота из Сейлор Мун?',
            'answers' => ['Луна и Артемис', 'Luna и Artemis', 'Луна/Артемис', 'luna и artemis', 'Луна и Артемис', 'Луна, Артемис']
        ]
    ];

    public function handle(Request $request, Closure $next)
    {
        $answer = trim($request->input('hao_cat_answer'));
        
        // Получаем вопрос из сессии
        $questionIndex = session('captcha_question', 0);
        $currentQuestion = $this->questions[$questionIndex];
        
        // Проверяем ответ
        $isValid = false;
        foreach ($currentQuestion['answers'] as $validAnswer) {
            if (strtolower($answer) === strtolower($validAnswer)) {
                $isValid = true;
                break;
            }
        }
        
        // Если ответ неверный
        if (!$isValid) {
            return back()
                ->withInput()
                ->with('captcha_error', '❌ Неправильный ответ! Вопрос: ' . $currentQuestion['question']);
        }
        
        // Удаляем ответ из запроса
        $request->request->remove('hao_cat_answer');
        
        return $next($request);
    }
    
    // Метод для генерации случайного вопроса (вызывать в контроллере)
    public static function getRandomQuestion()
    {
        $questions = [
            'Как звали кота Хао?',
            'Как звали кошку и кота из Сейлор Мун?'
        ];
        
        $index = array_rand($questions);
        session(['captcha_question' => $index]);
        
        return $questions[$index];
    }
}