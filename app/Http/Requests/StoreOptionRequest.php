<?php

namespace App\Http\Requests;

use App\Models\Question;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreOptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage', $this->route('course')) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'option' => ['required', 'string', 'max:255'],
            'is_correct' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var Question $question */
            $question = $this->route('question');

            if ($this->route('quiz')->attempts()->exists()) {
                $validator->errors()->add(
                    'option',
                    'Pilihan jawaban tidak dapat ditambahkan karena kuis sudah memiliki riwayat pengerjaan mahasiswa.'
                );

                return;
            }

            if ($this->boolean('is_correct') && $question->options()->where('is_correct', true)->exists()) {
                $validator->errors()->add(
                    'is_correct',
                    'Soal ini sudah memiliki jawaban benar. Nonaktifkan jawaban benar sebelumnya terlebih dahulu.'
                );
            }
        });
    }
}
