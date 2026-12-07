<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LearningPreferenceController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'target_score' => ['required', 'integer', 'min:0', 'max:100'],
            'notify_recommendations' => ['required', 'boolean'],
            'notify_deadlines' => ['required', 'boolean'],
            'notify_learning_reminders' => ['required', 'boolean'],
        ]);

        $request->user()->update($validated);

        return redirect()
            ->route('profile.edit')
            ->with('preferences-updated', 'Pengaturan belajar berhasil disimpan.');
    }
}
