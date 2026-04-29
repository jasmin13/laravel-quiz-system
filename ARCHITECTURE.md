# Architecture & Design Decisions

## Overview

The system is built around clean separation of concerns, with the most
critical design decision being the use of the **Strategy Pattern** for
evaluation logic.

## Database Design

| Table     | Purpose                                      |
|-----------|----------------------------------------------|
| quizzes   | Stores quiz title and description            |
| questions | Stores question body, type, image, video     |
| options   | Stores answer options with is_correct flag   |
| attempts  | Records each quiz attempt with final score   |
| answers   | Stores each answer as JSON value             |

### Key Decision: JSON answers column

The `answers.value` column stores all answer types as JSON. This means:
- Binary: `["yes_option_id"]`
- Single: `["option_id"]`
- Multiple: `["option_id_1", "option_id_2"]`
- Number: `["42"]`
- Text: `["Paris"]`

This avoids creating separate columns per type and keeps the schema
clean and extensible.

### Key Decision: correct_answer on questions

For Number and Text types, the correct answer is stored directly on the
`questions.correct_answer` column since these types don't use options.

## Strategy Pattern — Evaluation Engine

The most important architectural decision is the **Strategy Pattern**
for evaluation. The constraint from the assignment was:

> "Avoid hardcoded logic for each type in multiple places"

### How it works

AttemptController
└── QuizEvaluationService
└── EvaluatorFactory::make($type)
└── Returns the correct evaluator:
BinaryEvaluator
SingleChoiceEvaluator
MultipleChoiceEvaluator
NumberEvaluator
TextEvaluator


Each evaluator implements `QuestionEvaluatorInterface`:

```php
interface QuestionEvaluatorInterface
{
    public function evaluate(Question $question, array $value): bool;
}
```

### Why this is extensible

To add a new question type (e.g. "ordering" or "matching") in the future:

1. Create `OrderingEvaluator.php` implementing the interface
2. Add one line to `EvaluatorFactory::$map`
3. Add the type to the `questions.type` enum migration

**Nothing else changes.** No existing code is touched.

## Question Helper Method

`Question::usesOptions()` centralizes the logic of which types use
clickable options vs free-text input. This is called in both the
attempt Blade view and the quiz show view — one place to update if
types change.

## File Structure

app/
Models/ Quiz, Question, Option, Attempt, Answer
Http/Controllers/ QuizController, QuestionController, AttemptController
Services/ QuizEvaluationService
Quiz/
Evaluators/ Interface, Factory, 5 evaluator classes
resources/views/
layouts/ app.blade.php
quizzes/ index, create, show
questions/ create
attempts/ show, result
