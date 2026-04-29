<?php

namespace App\Quiz\Evaluators;

use App\Models\Question;

class TextEvaluator implements QuestionEvaluatorInterface
{
    public function evaluate(Question $question, array $value): bool
    {
        if (empty($value) || $question->correct_answer === null) return false;

        // Case-insensitive comparison, trim whitespace
        return strtolower(trim($value[0])) === strtolower(trim($question->correct_answer));
    }
}
