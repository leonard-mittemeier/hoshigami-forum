<?php

namespace App\Helpers;

class CaptchaHelper
{
    private static $questions = [
        [
            'text' => 'Как звали кота Хао?',
            'answers' => ['Матильда', 'matilda', 'Матемильда', 'matemilda']
        ],
        [
            'text' => 'Как звали кошку и кота из Сейлор Мун?',
            'answers' => ['Луна и Артемис', 'Luna и Artemis', 'Луна/Артемис', 'luna и artemis', 'Луна и Артемис', 'Луна, Артемис']
        ]
    ];
    
    public static function getRandomQuestion()
    {
        $index = array_rand(self::$questions);
        session(['captcha_question_index' => $index]);
        
        return self::$questions[$index]['text'];
    }
    
    public static function checkAnswer($answer)
    {
        $index = session('captcha_question_index', 0);
        $validAnswers = self::$questions[$index]['answers'];
        
        foreach ($validAnswers as $validAnswer) {
            if (strtolower(trim($answer)) === strtolower($validAnswer)) {
                return true;
            }
        }
        
        return false;
    }
}