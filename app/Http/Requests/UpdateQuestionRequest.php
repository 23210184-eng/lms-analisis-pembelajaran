<?php

namespace App\Http\Requests;

use App\Models\Question;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateQuestionRequest extends FormRequest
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
            'competency_id' => [
                'required',
                Rule::exists('competencies', 'id')->where('course_id', $this->route('course')->id),
            ],
            'question' => ['required', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var Question $question */
            $question = $this->route('question');

            if ($this->route('quiz')->attempts()->exists()
                && (int) $this->input('competency_id') !== (int) $question->competency_id) {
                $validator->errors()->add(
                    'competency_id',
                    'Kompetensi soal tidak dapat diubah karena kuis sudah memiliki riwayat pengerjaan mahasiswa.'
                );
            }
        });
    }
}
