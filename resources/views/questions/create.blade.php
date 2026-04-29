@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-xl shadow p-8 max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold mb-2">Add Question</h1>
        <p class="text-gray-500 mb-6">Quiz: <strong>{{ $quiz->title }}</strong></p>

        <form action="{{ route('questions.store', $quiz) }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Question Type --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Question Type</label>
                <select name="type" id="question-type"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <option value="binary" {{ old('type') == 'binary' ? 'selected' : '' }}>Binary (Yes/No)</option>
                    <option value="single" {{ old('type') == 'single' ? 'selected' : '' }}>Single Choice</option>
                    <option value="multiple" {{ old('type') == 'multiple' ? 'selected' : '' }}>Multiple Choice</option>
                    <option value="number" {{ old('type') == 'number' ? 'selected' : '' }}>Number Input</option>
                    <option value="text" {{ old('type') == 'text' ? 'selected' : '' }}>Text Input</option>
                </select>
                @error('type')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Question Body --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Question Text (HTML allowed)</label>
                <textarea name="body" rows="3"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    placeholder="e.g. What is the capital of France?">{{ old('body') }}</textarea>
                @error('body')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Image Upload --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Question Image (optional)</label>
                <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-3 py-2">
                @error('image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Video URL --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Video URL (optional, e.g. YouTube)</label>
                <input type="url" name="video_url" value="{{ old('video_url') }}"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    placeholder="https://youtube.com/watch?v=...">
            </div>

            {{-- Marks --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Marks</label>
                <input type="number" name="marks" value="{{ old('marks', 1) }}" min="1"
                    class="w-32 border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            {{-- Correct Answer (only for number and text types) --}}
            <div id="correct-answer-section" class="hidden mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Correct Answer
                </label>
                <input type="text" name="correct_answer" value="{{ old('correct_answer') }}" id="correct-answer-input"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    placeholder="e.g. 42 or Paris">
                @error('correct_answer')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-400 mt-1">
                    For number type, enter the exact number. For text, answer is case-insensitive.
                </p>
            </div>

            {{-- OPTIONS SECTION (shown/hidden by JS based on type) --}}
            <div id="options-section">

                {{-- Binary: just pick which is correct --}}
                <div id="binary-options" class="hidden mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Which answer is correct?</label>
                    <div class="flex gap-6">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="option_correct[0]" value="1" class="w-4 h-4 text-indigo-600">
                            Yes
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="option_correct[1]" value="1" class="w-4 h-4 text-indigo-600">
                            No
                        </label>
                    </div>
                </div>

                {{-- Single / Multiple: dynamic option builder --}}
                <div id="choice-options" class="hidden mb-6">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-gray-700">Options</label>
                        <button type="button" onclick="addOption()"
                            class="text-xs bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg hover:bg-indigo-100">
                            + Add Option
                        </button>
                    </div>
                    <div id="options-list" class="space-y-3"></div>
                    <p class="text-xs text-gray-400 mt-2">✓ Check the box to mark correct answer(s)</p>
                </div>

            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 font-medium">
                Save Question
            </button>

        </form>
    </div>

    {{-- JavaScript: show/hide sections + dynamic options --}}
    <script>
        let optionCount = 0;

        const typeSelect = document.getElementById('question-type');
        const binaryDiv = document.getElementById('binary-options');
        const choiceDiv = document.getElementById('choice-options');

        const correctAnswerSection = document.getElementById('correct-answer-section');
        const correctAnswerInput = document.getElementById('correct-answer-input');

        function updateUI() {
            const type = typeSelect.value;
            binaryDiv.classList.add('hidden');
            choiceDiv.classList.add('hidden');
            correctAnswerSection.classList.add('hidden');

            if (type === 'binary') binaryDiv.classList.remove('hidden');
            if (type === 'single' || type === 'multiple') {
                choiceDiv.classList.remove('hidden');
                if (optionCount === 0) {
                    addOption();
                    addOption();
                }
            }
            if (type === 'number' || type === 'text') {
                correctAnswerSection.classList.remove('hidden');
                correctAnswerInput.placeholder = type === 'number' ? 'e.g. 42' : 'e.g. Paris';
            }
        }

        function addOption() {
            const i = optionCount++;
            const type = typeSelect.value;
            const inputType = type === 'multiple' ? 'checkbox' : 'radio';
            const div = document.createElement('div');
            div.className = 'flex items-center gap-3 p-3 border rounded-lg bg-gray-50';
            div.innerHTML = `
            <input type="${inputType}" name="option_correct[${i}]" value="1"
                   class="w-4 h-4 text-indigo-600 shrink-0">
            <input type="text" name="option_text[${i}]"
                   placeholder="Option ${i + 1}"
                   class="flex-1 border rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-400">
            <input type="file" name="option_image[${i}]" accept="image/*"
                   class="text-xs text-gray-400">
            <button type="button" onclick="this.parentElement.remove()"
                    class="text-red-400 hover:text-red-600 text-lg leading-none">×</button>
        `;
            document.getElementById('options-list').appendChild(div);
        }

        typeSelect.addEventListener('change', updateUI);
        updateUI(); // run on page load
    </script>
@endsection
