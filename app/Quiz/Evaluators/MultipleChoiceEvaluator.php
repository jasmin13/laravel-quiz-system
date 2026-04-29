<?php

namespace App\Quiz\Evaluators;

use App\Models\Question;

class MultipleChoiceEvaluator implements QuestionEvaluatorInterface
{
    public function evaluate(Question $question, array $value): bool
    {
        if (empty($value)) return false;

        // Get all correct option IDs, sort them
        $correctIds  = $question->options
            ->where('is_correct', true)
            ->pluck('id')
            ->map(fn($id) => (int)$id)
            ->sort()
            ->values()
            ->toArray();

        // Sort the selected IDs too
        $selectedIds = collect($value)
            ->map(fn($id) => (int)$id)
            ->sort()
            ->values()
            ->toArray();

        // Both arrays must match exactly
        return $correctIds === $selectedIds;
    }
}
