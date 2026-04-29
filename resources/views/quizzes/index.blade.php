@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-8">All Quizzes</h1>

    @forelse($quizzes as $quiz)
        <div class="bg-white rounded-xl shadow p-6 mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold">{{ $quiz->title }}</h2>
                <p class="text-gray-500 text-sm mt-1">{{ $quiz->description }}</p>
                <span class="text-xs text-indigo-500 mt-2 block">
                    {{ $quiz->questions_count }} question(s)
                </span>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('quizzes.show', $quiz) }}"
                    class="text-sm bg-gray-100 px-4 py-2 rounded-lg hover:bg-gray-200">
                    Manage
                </a>
                <a href="{{ route('attempts.show', $quiz) }}"
                    class="text-sm bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    Take Quiz
                </a>
            </div>
        </div>
    @empty
        <div class="text-center py-20 text-gray-400">
            <p class="text-2xl mb-4">No quizzes yet</p>
            <a href="{{ route('quizzes.create') }}" class="text-indigo-600 underline">
                Create your first quiz
            </a>
        </div>
    @endforelse
@endsection
