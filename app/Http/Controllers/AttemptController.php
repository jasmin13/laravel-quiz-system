<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Attempt;
use App\Models\Answer;
use App\Services\QuizEvaluationService;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    protected QuizEvaluationService $evaluator;

    public function __construct(QuizEvaluationService $evaluator)
    {
        $this->evaluator = $evaluator;
    }

    // Show the quiz attempt page
    public function show(Quiz $quiz)
    {
        $quiz->load('questions.options');

        if ($quiz->questions->isEmpty()) {
            return redirect()->route('quizzes.show', $quiz)
                ->with('success', 'Add at least one question before attempting.');
        }

        return view('attempts.show', compact('quiz'));
    }

    // Handle quiz submission
    public function submit(Request $request, Quiz $quiz)
    {
        $quiz->load('questions.options');

        // Step 1: Validate participant name
        $request->validate([
            'participant_name' => 'required|string|max:255',
        ]);

        // Step 2: Create the attempt record
        $attempt = Attempt::create([
            'quiz_id'          => $quiz->id,
            'participant_name' => $request->input('participant_name'),
            'score'            => 0,
            'total_marks'      => $quiz->questions->sum('marks'),
        ]);

        // Step 3: Save each answer + evaluate it
        $totalScore = 0;

        foreach ($quiz->questions as $question) {
            $rawAnswer = $request->input("answers.{$question->id}");

            // Normalize answer into array
            $value = is_array($rawAnswer)
                ? $rawAnswer
                : ($rawAnswer !== null ? [$rawAnswer] : []);

            // Evaluate correctness using the service
            $isCorrect = $this->evaluator->evaluate($question, $value);

            if ($isCorrect) {
                $totalScore += $question->marks;
            }

            // Save the answer
            Answer::create([
                'attempt_id'  => $attempt->id,
                'question_id' => $question->id,
                'value'       => $value,
                'is_correct'  => $isCorrect,
            ]);
        }

        // Step 4: Update the final score
        $attempt->update([
            'score'        => $totalScore,
            'submitted_at' => now(),
        ]);

        return redirect()->route('attempts.result', $attempt);
    }

    // Show the result page
    public function result(Attempt $attempt)
    {
        $attempt->load('quiz', 'answers.question.options');
        return view('attempts.result', compact('attempt'));
    }
}
