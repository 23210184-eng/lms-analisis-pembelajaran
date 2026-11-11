<?php

namespace App\Http\Requests;

use App\Models\Option;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateOptionRequest extends FormRequest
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
            /** @var Option $option */
            $option = $this->route('option');
            $isCorrect = $this->boolean('is_correct');
            $wasCorrect = (bool) $option->is_correct;

            if ($this->route('quiz')->attempts()->exists() && $isCorrect !== $wasCorrect) {
                $validator->errors()->add(
                    'is_correct',
                    'Status jawaban benar tidak dapat diubah karena kuis sudah memiliki riwayat pengerjaan mahasiswa.'
                );

                return;
            }

            if (! $wasCorrect && $isCorrect) {
                $hasOtherCorrect = $option->question->options()
                    ->where('is_correct', true)
                    ->where('id', '!=', $option->id)
                    ->exists();

                if ($hasOtherCorrect) {
                    $validator->errors()->add(
                        'is_correct',
                        'Soal ini sudah memiliki jawaban benar. Nonaktifkan jawaban benar sebelumnya terlebih dahulu.'
                    );
                }
            }
        });
    }
}
