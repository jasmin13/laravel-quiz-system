<?php

namespace App\Quiz\Evaluators;

use InvalidArgumentException;

class EvaluatorFactory
{
    private static array $map = [
        'binary'   => BinaryEvaluator::class,
        'single'   => SingleChoiceEvaluator::class,
        'multiple' => MultipleChoiceEvaluator::class,
        'number'   => NumberEvaluator::class,
        'text'     => TextEvaluator::class,
    ];

    public static function make(string $type): QuestionEvaluatorInterface
    {
        if (!isset(self::$map[$type])) {
            throw new InvalidArgumentException("No evaluator found for type: {$type}");
        }

        return new self::$map[$type]();
    }
}
