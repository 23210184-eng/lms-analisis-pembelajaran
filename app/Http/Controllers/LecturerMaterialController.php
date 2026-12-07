<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\OwnsCourses;
use App\Models\Material;
use App\Models\Topic;
use Illuminate\Http\Request;

class LecturerMaterialController extends Controller
{
    use OwnsCourses;

    public const TYPES = [
        'teks'   => 'Teks',
        'video'  => 'Video (tautan)',
        'pdf'    => 'PDF (tautan)',
        'tautan' => 'Tautan lain',
    ];

    public function store(Request $request, Topic $topic)
    {
        $this->authorizeCourse($topic->course_id);

        $topic->materials()->create($this->validated($request));

        return back()->with('status', 'Materi ditambahkan.');
    }

    public function edit(Material $material)
    {
        $material->load('topic.course');
        $this->authorizeCourse($material->topic->course_id);

        return view('lecturer.materials.edit', [
            'material' => $material,
            'course'   => $material->topic->course,
            'types'    => self::TYPES,
        ]);
    }

    public function update(Request $request, Material $material)
    {
        $material->load('topic');
        $this->authorizeCourse($material->topic->course_id);

        $material->update($this->validated($request));

        return redirect()
            ->route('lecturer.topics.index', $material->topic->course_id)
            ->with('status', 'Materi diperbarui.');
    }

    public function destroy(Material $material)
    {
        $material->load('topic');
        $this->authorizeCourse($material->topic->course_id);

        $material->delete();

        return back()->with('status', 'Materi dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'   => 'required|string|max:150',
            'type'    => 'required|in:' . implode(',', array_keys(self::TYPES)),
            'content' => 'nullable|string|max:20000',
        ]);
    }
}
