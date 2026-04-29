<?php

namespace App\Quiz\Evaluators;

use App\Models\Question;

interface QuestionEvaluatorInterface
{
    public function evaluate(Question $question, array $value): bool;
}
