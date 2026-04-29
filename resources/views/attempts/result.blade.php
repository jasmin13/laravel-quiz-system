@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">

        {{-- Score Card --}}
        <div class="bg-white rounded-xl shadow p-8 mb-6 text-center">
            <h1 class="text-3xl font-bold mb-1">{{ $attempt->quiz->title }}</h1>
            <p class="text-gray-500 mb-6">Attempted by: <strong>{{ $attempt->participant_name }}</strong></p>

            {{-- Score Circle --}}
            @php
                $percentage = $attempt->total_marks > 0 ? round(($attempt->score / $attempt->total_marks) * 100) : 0;
                $color =
                    $percentage >= 70 ? 'text-green-600' : ($percentage >= 40 ? 'text-yellow-500' : 'text-red-500');
            @endphp

            <div
                class="inline-flex flex-col items-center justify-center w-36 h-36
                    rounded-full border-8 border-indigo-100 mb-4">
                <span class="text-4xl font-bold {{ $color }}">{{ $percentage }}%</span>
            </div>

            <p class="text-xl text-gray-700">
                You scored <strong>{{ $attempt->score }}</strong>
                out of <strong>{{ $attempt->total_marks }}</strong>
            </p>

            <p class="mt-2 text-lg font-semibold {{ $color }}">
                @if ($percentage >= 70)
                    🎉 Excellent!
                @elseif($percentage >= 40)
                    👍 Good effort!
                @else
                    📚 Keep practicing!
                @endif
            </p>
        </div>

        {{-- Answer Review --}}
        <h2 class="text-xl font-bold mb-4">Answer Review</h2>

        @foreach ($attempt->answers as $index => $answer)
            @php $question = $answer->question; @endphp
            <div
                class="bg-white rounded-xl shadow p-5 mb-4 border-l-4
        {{ $answer->is_correct ? 'border-green-400' : 'border-red-400' }}">

                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <span
                            class="text-xs uppercase font-semibold
                    {{ $answer->is_correct ? 'text-green-600' : 'text-red-500' }}">
                            {{ $answer->is_correct ? '✓ Correct' : '✗ Incorrect' }}
                        </span>
                        <p class="mt-1 font-medium">{!! $question->body !!}</p>
                    </div>
                    <span class="text-sm text-gray-400 ml-4">
                        {{ $answer->is_correct ? $question->marks : 0 }} / {{ $question->marks }}
                    </span>
                </div>

                {{-- Show what user answered --}}
                <div class="mt-3 text-sm">
                    <span class="text-gray-500">Your answer: </span>
                    @if ($question->usesOptions())
                        @php
                            $selectedIds = collect($answer->value)->map(fn($v) => (int) $v);
                            $selectedOptions = $question->options->whereIn('id', $selectedIds);
                        @endphp
                        <span class="font-medium">
                            {{ $selectedOptions->pluck('text')->join(', ') ?: 'No answer' }}
                        </span>
                    @else
                        <span class="font-medium">{{ $answer->value[0] ?? 'No answer' }}</span>
                    @endif
                </div>

                {{-- Show correct answer --}}
                @if (!$answer->is_correct)
                    <div class="mt-1 text-sm">
                        <span class="text-gray-500">Correct answer: </span>
                        @if ($question->usesOptions())
                            <span class="text-green-600 font-medium">
                                {{ $question->options->where('is_correct', true)->pluck('text')->join(', ') }}
                            </span>
                        @else
                            <span class="text-green-600 font-medium">{{ $question->correct_answer }}</span>
                        @endif
                    </div>
                @endif

            </div>
        @endforeach

        <div class="flex gap-4 mb-10">
            <a href="{{ route('attempts.show', $attempt->quiz) }}"
                class="flex-1 text-center bg-indigo-600 text-white py-3 rounded-xl
                  hover:bg-indigo-700 font-semibold">
                Try Again
            </a>
            <a href="{{ route('quizzes.index') }}"
                class="flex-1 text-center bg-gray-100 text-gray-700 py-3 rounded-xl
                  hover:bg-gray-200 font-semibold">
                All Quizzes
            </a>
        </div>

    </div>
@endsection
