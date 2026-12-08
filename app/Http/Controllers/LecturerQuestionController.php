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

        $topics = $course->topics()
            ->orderBy('order')
            ->withCount(['questions', 'quizAttempts'])
            ->get();

        $selected = $topics->firstWhere('id', (int) $request->query('topik')) ?? $topics->first();

        $questions = $selected
            ? $selected->questions()
                ->with('choices')
                ->withCount('quizAnswers')
                ->orderBy('id')
                ->paginate(10)
                ->withQueryString()
            : null;

        return view('lecturer.questions.index', compact('course', 'topics', 'selected', 'questions'));
    }

    public function create(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $topics = $course->topics()->orderBy('order')->get();
        $initialTopicId = (int) $request->query('topik', $topics->first()?->id);

        if (! $topics->contains('id', $initialTopicId)) {
            $initialTopicId = $topics->first()?->id;
        }

        return view('lecturer.questions.create', compact('course', 'topics', 'initialTopicId'));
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
        ], $this->validationMessages(), $this->validationAttributes());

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
            ->with('status', 'Soal berhasil ditambahkan.');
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
        ], $this->validationMessages(), $this->validationAttributes());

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
            ->with('status', 'Soal berhasil diperbarui.');
    }

    public function destroy(Question $question)
    {
        $question->load('topic');
        $this->authorizeCourse($question->topic->course_id);

        $answers = $question->quizAnswers()->count();

        if ($answers > 0) {
            return back()->withErrors([
                'question' => "Soal ini sudah dijawab {$answers} kali. Ubah isi soal jika ada yang perlu diperbaiki.",
            ]);
        }

        $question->delete();

        return back()->with('status', 'Soal berhasil dihapus.');
    }
}
