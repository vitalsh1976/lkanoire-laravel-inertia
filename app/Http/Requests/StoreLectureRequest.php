<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLectureRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'course' => 'required',
            'theme' => 'required|string:max(400)',
            'teacher' => 'required|string:max(400)',
            'files' => ['required', 'array', 'min:1', 'max:10'],
            'files.*' => ['required', 'file']
        ];
    }

    /**
     * Кастомные сообщения об ошибках (аналог второго массива в $request->validate).
     */
    public function messages(): array
    {
        return [
            'files.required'   => 'Прикрепите хотя бы один файл.',
            'files.min'        => 'Прикрепите хотя бы один файл.',
            'files.max'        => 'Можно загрузить не более 10 файлов.',
            'files.*.required' => 'Выберите файл или удалите пустое поле.',
            'files.*.file'     => 'Поле должно содержать файл.',
            'files.*.mimes'    => 'Один из файлов имеет недопустимый формат (допустимы: jpg, png, pdf, docx).',
            'files.*.max'      => 'Размер каждого файла не должен превышать 5 МБ.',
            'theme.required' => 'Введите тему лекции',
            'teacher.required' => 'Укажите преподавателя',
            'course.required' => 'Выберите курс'

        ];
    }
}
