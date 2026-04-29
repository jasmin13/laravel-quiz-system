<?php

namespace App\Services;

use App\Models\Question;
use App\Quiz\Evaluators\EvaluatorFactory;

class QuizEvaluationService
{
    public function evaluate(Question $question, array $value): bool
    {
        $evaluator = EvaluatorFactory::make($question->type);
        return $evaluator->evaluate($question, $value);
    }
}
