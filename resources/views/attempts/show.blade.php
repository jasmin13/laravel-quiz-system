@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-xl shadow p-6 mb-6">
            <h1 class="text-2xl font-bold">{{ $quiz->title }}</h1>
            <p class="text-gray-500 mt-1">{{ $quiz->description }}</p>
            <p class="text-sm text-indigo-500 mt-2">
                {{ $quiz->questions->count() }} questions ·
                {{ $quiz->questions->sum('marks') }} total marks
            </p>
        </div>

        <form action="{{ route('attempts.submit', $quiz) }}" method="POST">
            @csrf

            {{-- Participant Name --}}
            <div class="bg-white rounded-xl shadow p-6 mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                <input type="text" name="participant_name"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    placeholder="Enter your name" required>
            </div>

            {{-- Questions --}}
            @foreach ($quiz->questions as $index => $question)
                <div class="bg-white rounded-xl shadow p-6 mb-4">

                    {{-- Question Header --}}
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <span
                                class="text-xs font-semibold uppercase tracking-wide
                                 text-indigo-500 bg-indigo-50 px-2 py-1 rounded">
                                Q{{ $index + 1 }} · {{ $question->type }}
                            </span>
                            <p class="mt-3 text-gray-800 font-medium text-lg">
                                {!! $question->body !!}
                            </p>
                        </div>
                        <span class="text-sm text-gray-400 ml-4 shrink-0">
                            {{ $question->marks }} mark(s)
                        </span>
                    </div>

                    {{-- Question Image --}}
                    @if ($question->image_path)
                        <img src="{{ Storage::url($question->image_path) }}" class="mb-4 rounded-lg max-h-48"
                            alt="Question image">
                    @endif

                    {{-- Question Video --}}
                    @if ($question->video_url)
                        <a href="{{ $question->video_url }}" target="_blank"
                            class="inline-flex items-center gap-1 text-indigo-500 text-sm mb-4 hover:underline">
                            🎬 Watch Video
                        </a>
                    @endif

                    {{-- Answer Input based on type --}}
                    @if ($question->type === 'binary')
                        <div class="flex gap-6">
                            @foreach ($question->options as $option)
                                <label
                                    class="flex items-center gap-2 cursor-pointer bg-gray-50
                                  hover:bg-indigo-50 px-5 py-3 rounded-lg border
                                  hover:border-indigo-300 transition">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}"
                                        class="w-4 h-4 text-indigo-600">
                                    <span class="font-medium">{{ $option->text }}</span>
                                </label>
                            @endforeach
                        </div>
                    @elseif($question->type === 'single')
                        <div class="space-y-2">
                            @foreach ($question->options as $option)
                                <label
                                    class="flex items-center gap-3 cursor-pointer bg-gray-50
                                  hover:bg-indigo-50 px-4 py-3 rounded-lg border
                                  hover:border-indigo-300 transition">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}"
                                        class="w-4 h-4 text-indigo-600 shrink-0">
                                    <span>
                                        {{ $option->text }}
                                        @if ($option->image_path)
                                            <img src="{{ Storage::url($option->image_path) }}" class="mt-1 h-16 rounded"
                                                alt="">
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @elseif($question->type === 'multiple')
                        <p class="text-xs text-gray-400 mb-2">Select all correct answers</p>
                        <div class="space-y-2">
                            @foreach ($question->options as $option)
                                <label
                                    class="flex items-center gap-3 cursor-pointer bg-gray-50
                                  hover:bg-indigo-50 px-4 py-3 rounded-lg border
                                  hover:border-indigo-300 transition">
                                    <input type="checkbox" name="answers[{{ $question->id }}][]"
                                        value="{{ $option->id }}" class="w-4 h-4 text-indigo-600 shrink-0">
                                    <span>
                                        {{ $option->text }}
                                        @if ($option->image_path)
                                            <img src="{{ Storage::url($option->image_path) }}" class="mt-1 h-16 rounded"
                                                alt="">
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @elseif($question->type === 'number')
                        <input type="number" step="any" name="answers[{{ $question->id }}]"
                            class="w-48 border rounded-lg px-3 py-2 focus:outline-none
                              focus:ring-2 focus:ring-indigo-400"
                            placeholder="Enter a number">
                    @elseif($question->type === 'text')
                        <input type="text" name="answers[{{ $question->id }}]"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none
                              focus:ring-2 focus:ring-indigo-400"
                            placeholder="Type your answer...">
                    @endif

                </div>
            @endforeach

            <button type="submit"
                class="w-full bg-green-600 text-white py-3 rounded-xl
                       hover:bg-green-700 font-semibold text-lg mb-10">
                Submit Quiz ✓
            </button>

        </form>
    </div>
@endsection
