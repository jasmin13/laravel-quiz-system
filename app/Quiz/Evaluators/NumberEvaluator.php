<?php

namespace App\Quiz\Evaluators;

use App\Models\Question;

class NumberEvaluator implements QuestionEvaluatorInterface
{
    public function evaluate(Question $question, array $value): bool
    {
        if (empty($value) || $question->correct_answer === null) return false;

        return (float) $value[0] === (float) $question->correct_answer;
    }
}
