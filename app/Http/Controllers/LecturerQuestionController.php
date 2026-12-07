<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\OwnsCourses;
use App\Models\Course;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LecturerQuestionController extends Controller
{
    use OwnsCourses;

    public function index(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $topics = $course->topics()->orderBy('order')->withCount('questions')->get();

        $selected = $topics->firstWhere('id', (int) $request->query('topik')) ?? $topics->first();

        $questions = $selected
            ? $selected->questions()->with('choices')->orderBy('id')->get()
            : collect();

        return view('lecturer.questions.index', compact('course', 'topics', 'selected', 'questions'));
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $data = $request->validate([
            'topic_id'  => ['required', 'integer', Rule::exists('topics', 'id')->where('course_id', $course->id)],
            'text'      => 'required|string|max:1000',
            'choices'   => 'required|array|size:4',
            'choices.*' => 'required|string|max:255',
            'correct'   => 'required|integer|in:0,1,2,3',
        ]);

        DB::transaction(function () use ($data) {
            $question = Question::create([
                'topic_id' => $data['topic_id'],
                'text'     => $data['text'],
            ]);

            foreach ($data['choices'] as $i => $text) {
                $question->choices()->create([
                    'text'       => $text,
                    'is_correct' => (int) $i === (int) $data['correct'],
                ]);
            }
        });

        return redirect()
            ->route('lecturer.questions.index', ['course' => $course->id, 'topik' => $data['topic_id']])
            ->with('status', 'Soal ditambahkan.');
    }

    public function edit(Question $question)
    {
        $question->load('topic.course', 'choices');
        $this->authorizeCourse($question->topic->course_id);

        return view('lecturer.questions.edit', [
            'question' => $question,
            'course'   => $question->topic->course,
        ]);
    }

    public function update(Request $request, Question $question)
    {
        $question->load('topic', 'choices');
        $this->authorizeCourse($question->topic->course_id);

        $ids = $question->choices->pluck('id')->all();

        $data = $request->validate([
            'text'       => 'required|string|max:1000',
            'choices'    => 'required|array',
            'choices.*'  => 'required|string|max:255',
            'correct_id' => ['required', 'integer', Rule::in($ids)],
        ]);

        abort_unless(
            count($data['choices']) === count($ids) && ! array_diff(array_keys($data['choices']), $ids),
            422
        );

        // Pilihan diperbarui di tempat agar riwayat jawaban mahasiswa tetap utuh
        DB::transaction(function () use ($question, $data) {
            $question->update(['text' => $data['text']]);

            foreach ($question->choices as $choice) {
                $choice->update([
                    'text'       => $data['choices'][$choice->id],
                    'is_correct' => $choice->id === (int) $data['correct_id'],
                ]);
            }
        });

        return redirect()
            ->route('lecturer.questions.index', [
                'course' => $question->topic->course_id,
                'topik'  => $question->topic_id,
            ])
            ->with('status', 'Soal diperbarui.');
    }

    public function destroy(Question $question)
    {
        $question->load('topic');
        $this->authorizeCourse($question->topic->course_id);

        $question->delete();

        return back()->with('status', 'Soal dihapus.');
    }
}
