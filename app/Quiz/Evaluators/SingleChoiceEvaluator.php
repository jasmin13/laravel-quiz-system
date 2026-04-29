<?php

namespace App\Quiz\Evaluators;

use App\Models\Question;

class SingleChoiceEvaluator implements QuestionEvaluatorInterface
{
    public function evaluate(Question $question, array $value): bool
    {
        if (empty($value)) return false;

        $selectedOptionId = (int) $value[0];

        $correctOption = $question->options
            ->where('is_correct', true)
            ->first();

        return $correctOption && $correctOption->id === $selectedOptionId;
    }
}
