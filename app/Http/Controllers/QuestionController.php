<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    // Show the "Add Question" form
    public function create(Quiz $quiz)
    {
        return view('questions.create', compact('quiz'));
    }

    // Save the question + its options to the database
    public function store(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'type' => 'required|in:binary,single,multiple,short,number,text',
            'body' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'video_url' => 'nullable|url',
            'marks' => 'required|integer|min:1',
            'correct_answer' => 'required_if:type,number,text'
        ]);

        // Handle image upload if provided
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('questions', 'public');
        }
        // Create the question
        $question = $quiz->questions()->create([
            'type' => $validated['type'],
            'body' => $validated['body'],
            'image_path' => $imagePath,
            'video_url' => $validated['video_url'] ?? null,
            'marks' => $validated['marks'],
            'order' => $quiz->questions()->count()
        ]);

        // After creating the question, save correct_answer for number/text
        if (in_array($question->type, ['number', 'text'])) {
            $question->update([
                'correct_answer' => $request->input('correct_answer')
            ]);
        }

        // Save options (only for binary, single, and multiple choice questions)
        if ($question->usesOptions()) {
            $this->saveOptions($request, $question);
        }

        return redirect()->route('quizzes.show', $quiz)->with('success', 'Question added successfully.');
    }

    // Private helper to save options for a question
    private function saveOptions(Request $request, Question $question)
    {
        $optionTexts = $request->input('option_text', []);
        $correctFlags = $request->input('option_correct', []);

        // For Binary Questions, auto-create Yes/No options
        if ($question->type === 'binary') {
            $question->options()->createMany([
                ['text' => 'Yes', 'is_correct' => isset($correctFlags[0])],
                ['text' => 'No', 'is_correct' => isset($correctFlags[1])],
            ]);
            return;
        }

        // For Single and Multiple Choice, save user-provided options
        foreach ($optionTexts as $index => $text) {
            if (empty(trim($text))) continue; // Skip empty options

            $optionImagePath = null;
            if ($request->hasFile("option_image.$index")) {
                $optionImagePath = $request->file("option_image.$index")->store('options', 'public');
            }

            $question->options()->create([
                'text' => $text,
                'image_path' => $optionImagePath,
                'is_correct' => isset($correctFlags[$index])
            ]);
        }
    }
}
