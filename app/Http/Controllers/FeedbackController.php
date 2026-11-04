<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FeedbackController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const TOPICS = [
        'Вопрос',
        'Предложение',
        'Жалоба',
        'Другое',
    ];

    public function create(): View
    {
        return view('feedback.create', [
            'topics' => self::TOPICS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s\-()]{7,30}$/'],
            'topic' => ['required', Rule::in(self::TOPICS)],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'consent' => ['accepted'],
        ], [
            'name.required' => 'Укажите имя.',
            'name.min' => 'Имя должно содержать не менее :min символов.',
            'name.max' => 'Имя не должно быть длиннее :max символов.',
            'email.required' => 'Укажите адрес электронной почты.',
            'email.email' => 'Укажите корректный адрес электронной почты.',
            'email.max' => 'Адрес электронной почты слишком длинный.',
            'phone.max' => 'Номер телефона слишком длинный.',
            'phone.regex' => 'Укажите корректный номер телефона.',
            'topic.required' => 'Выберите тему обращения.',
            'topic.in' => 'Выбрана недопустимая тема обращения.',
            'message.required' => 'Введите текст обращения.',
            'message.min' => 'Сообщение должно содержать не менее :min символов.',
            'message.max' => 'Сообщение не должно быть длиннее :max символов.',
            'consent.accepted' => 'Необходимо согласие на обработку персональных данных.',
        ], [
            'name' => 'имя',
            'email' => 'email',
            'phone' => 'телефон',
            'topic' => 'тема',
            'message' => 'сообщение',
            'consent' => 'согласие',
        ]);

        $data['consent'] = $request->boolean('consent');

        $filename = 'feedback_'
            .now()->format('Y-m-d_H-i-s')
            .'_'.Str::uuid()
            .'.json';

        Storage::disk('local')->put(
            'submissions/'.$filename,
            json_encode(
                $data,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            )
        );

        return redirect()
            ->route('feedback.create')
            ->with('success', 'Спасибо! Ваше обращение сохранено.');
    }
}
