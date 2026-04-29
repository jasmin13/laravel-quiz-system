# AI Usage Documentation

## Tools Used

- **Perplexity AI** — used throughout development for step-by-step
  guidance, architecture decisions, and debugging

## How AI Was Used

### 1. Architecture Planning
**Prompt:** "How should I structure a Laravel quiz system that supports
multiple question types without hardcoding logic for each type?"

**AI Response:** Suggested the Strategy Pattern with an EvaluatorFactory
and individual evaluator classes per type.

**My decision:** Accepted this approach as it directly satisfies the
assignment constraint of avoiding hardcoded logic.

### 2. Database Schema
**Prompt:** "What is the best way to store answers for different question
types in one column?"

**AI Response:** Suggested using a JSON column with Laravel's array cast.

**Correction I made:** AI initially didn't include `correct_answer` on
the questions table for Number and Text types. I identified this gap
when testing and added the column via a new migration.

### 3. Migration Order Bug
**Prompt:** "Why is my options migration failing with foreign key error?"

**AI Response:** Explained that migration files had the same timestamp
so they ran in the wrong order. Fixed by renaming files with spaced
timestamps.

**What I learned:** Laravel runs migrations in alphabetical/timestamp
order. Foreign key tables must be created before the tables that
reference them.

### 4. Evaluation Logic
**Prompt:** "Write the MultipleChoiceEvaluator that checks if the user
selected exactly all correct options."

**AI Response:** Provided the evaluator using `sort()->values()` to
compare arrays regardless of order.

**Correction I made:** Verified that integer casting `(int)` was applied
to both sides before comparison since form values come as strings.

### 5. Debugging
Used AI to identify routing errors (404, 500) by analyzing error
messages and route:list output.

## What I Did Manually

- Created all migration files and ran them
- Set up the MySQL database
- Configured .env file
- Tested all 5 question types end to end
- Debugged route conflicts
- Verified evaluation logic correctness by creating test quizzes

## AI Limitations Encountered

- AI suggested constructor injection for QuizEvaluationService which
  caused a 500 error. Resolved by understanding Laravel's service
  container binding.
- AI did not initially handle the correct_answer field for Number/Text
  types — caught during manual testing.
