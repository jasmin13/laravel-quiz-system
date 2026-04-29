@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold">{{ $quiz->title }}</h1>
            <p class="text-gray-500 mt-1">{{ $quiz->description }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('questions.create', $quiz) }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">
                + Add Question
            </a>
            <a href="{{ route('attempts.show', $quiz) }}"
               class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700">
                ▶ Take Quiz
            </a>
        </div>
    </div>

    {{-- Questions List --}}
    @forelse($quiz->questions as $index => $question)
        <div class="bg-white rounded-xl shadow p-5 mb-4">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <span class="text-xs font-semibold uppercase tracking-wide text-indigo-500 bg-indigo-50 px-2 py-1 rounded">
                        {{ $question->type }}
                    </span>
                    <p class="mt-2 font-medium">{!! $question->body !!}</p>

                    @if($question->image_path)
                        <img src="{{ Storage::url($question->image_path) }}"
                             class="mt-2 h-24 rounded" alt="Question image">
                    @endif

                    @if($question->video_url)
                        <a href="{{ $question->video_url }}" target="_blank"
                           class="text-indigo-500 text-sm mt-1 block">🎬 Video Link</a>
                    @endif
                </div>
                <span class="text-sm text-gray-400 ml-4">{{ $question->marks }} mark(s)</span>
            </div>

            {{-- Show options if this question type uses them --}}
            @if($question->usesOptions())
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($question->options as $option)
                        <span class="px-3 py-1 rounded-full text-sm
                            {{ $option->is_correct ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $option->text }}
                            @if($option->is_correct) ✓ @endif
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <div class="text-center py-16 text-gray-400">
            <p class="text-lg">No questions yet.</p>
            <a href="{{ route('questions.create', $quiz) }}" class="text-indigo-500 underline mt-2 block">
                Add your first question
            </a>
        </div>
    @endforelse
@endsection
