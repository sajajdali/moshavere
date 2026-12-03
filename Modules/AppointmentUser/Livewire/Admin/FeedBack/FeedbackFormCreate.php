<?php

namespace Modules\AppointmentUser\Livewire\Admin\FeedBack;

use Livewire\Component;
use Livewire\Attributes\Locked;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Modules\Place\app\Models\Place;
use Modules\Service\app\Models\Service;
use Modules\User\Entities\User;
use Modules\AppointmentUser\app\Models\FeedbackForm;
use Modules\AppointmentUser\app\Models\FeedbackFormQuestion;

class FeedbackFormCreate extends Component
{
    #[Locked]
    public ?int $formId = null;

    #[Locked]
    public bool $hasAnswers = false;

    public array $form = [
        'title' => '',
        'description' => '',
        'doctor_id' => '',
        'service_id' => '',
        'place_id' => '',
        'active' => true,
    ];

    public array $questions = [];

    public function boot(): void
    {
        $this->authorize('SUPER_ADMIN');
    }

    public function mount(?int $formId = null)
    {
        if ($formId !== null) {
            $feedbackForm = FeedbackForm::with('questions')->findOrFail($formId);
            $this->formId = $feedbackForm->id;
            $this->hasAnswers = $feedbackForm->answers()->exists();
            foreach (array_keys($this->form) as $key) {
                $this->form[$key] = $feedbackForm->{$key} ?? '';
            }
            $this->questions = $this->questionData($feedbackForm);
            return;
        }

        $this->addQuestion();
        // when there is only one choice, bind to it automatically and hide the select
        foreach (['doctor_id' => $this->doctors(), 'service_id' => $this->services(), 'place_id' => $this->places()] as $key => $items) {
            if ($items->count() === 1) {
                $this->form[$key] = $items->first()->id;
            }
        }
    }

    private function questionData(FeedbackForm $form): array
    {
        return $form->questions->map(fn ($question) => [
            'id' => $question->id,
            'title' => $question->title,
            'type' => $question->type,
            'options' => implode("\n", $question->options ?? []),
            'required' => (bool) $question->required,
        ])->all();
    }

    private function doctors()
    {
        return User::doctors_query()?->get() ?? collect();
    }

    private function services()
    {
        return Service::active()->get();
    }

    private function places()
    {
        return Place::active()->get();
    }

    public function addQuestion()
    {
        $this->questions[] = [
            'title' => '',
            'type' => FeedbackFormQuestion::TYPE_RADIO,
            'options' => '',
            'required' => true,
        ];
    }

    public function removeQuestion(int $index)
    {
        unset($this->questions[$index]);
        $this->questions = array_values($this->questions);
    }

    public function moveQuestion(int $index, int $direction)
    {
        $target = $index + $direction;
        if (! isset($this->questions[$target])) {
            return;
        }
        [$this->questions[$index], $this->questions[$target]] = [$this->questions[$target], $this->questions[$index]];
    }

    private function parseOptions(?string $options): array
    {
        return array_values(array_unique(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $options)))));
    }

    public function save()
    {
        $this->authorize('SUPER_ADMIN');
        $this->validate([
            'form.title' => 'required|string|max:255',
            'form.description' => 'nullable|string|max:10000',
            'form.doctor_id' => 'nullable|exists:users,id',
            'form.service_id' => 'nullable|exists:services,id',
            'form.place_id' => 'nullable|exists:places,id',
            'questions' => 'required|array|min:1',
            'questions.*.title' => 'required|string|max:255',
            'questions.*.type' => 'required|in:' . implode(',', array_keys(FeedbackFormQuestion::types())),
            'questions.*.id' => ['nullable', 'integer', 'distinct', Rule::exists('feedback_form_questions', 'id')->where('feedback_form_id', $this->formId ?? 0)],
            'questions.*.options' => 'nullable|string',
            'questions.*.required' => 'required|boolean',
        ], [
            'form.title.required' => 'عنوان نظرسنجی را وارد کنید',
            'questions.required' => 'حداقل یک سوال اضافه کنید',
            'questions.min' => 'حداقل یک سوال اضافه کنید',
            'questions.*.title.required' => 'متن سوال را وارد کنید',
        ]);

        foreach ($this->questions as $i => $question) {
            if (in_array($question['type'], FeedbackFormQuestion::typesWithOptions(), true)
                && count($this->parseOptions($question['options'])) < 2) {
                $this->addError("questions.$i.options", 'حداقل دو گزینه (هر گزینه در یک خط) وارد کنید');
                return;
            }
        }

        $saved = DB::transaction(function () {
            $feedbackForm = $this->formId
                ? FeedbackForm::lockForUpdate()->findOrFail($this->formId)
                : new FeedbackForm;

            // Never remove or reinterpret questions that already have recorded answers.
            if ($feedbackForm->exists && $feedbackForm->answers()->exists()
                && $this->questions != $this->questionData($feedbackForm)) {
                $this->hasAnswers = true;
                $this->addError('questions', 'برای حفظ پاسخ‌های ثبت‌شده، تغییر سوالات این فرم امکان‌پذیر نیست.');
                return false;
            }

            $feedbackForm->fill([
                'title' => $this->form['title'],
                'description' => ($this->form['description'] ?? '') === '' ? null : $this->form['description'],
                'doctor_id' => $this->form['doctor_id'] ?: null,
                'service_id' => $this->form['service_id'] ?: null,
                'place_id' => $this->form['place_id'] ?: null,
                'active' => (bool) $this->form['active'],
            ]);
            $feedbackForm->save();

            if ($feedbackForm->answers()->exists()) {
                return true;
            }

            $keptIds = [];
            foreach ($this->questions as $i => $question) {
                $hasOptions = in_array($question['type'], FeedbackFormQuestion::typesWithOptions(), true);
                $savedQuestion = isset($question['id'])
                    ? $feedbackForm->questions()->findOrFail($question['id'])
                    : $feedbackForm->questions()->make();
                $savedQuestion->fill([
                    'title' => $question['title'],
                    'type' => $question['type'],
                    'options' => $hasOptions ? $this->parseOptions($question['options']) : null,
                    'required' => (bool) $question['required'],
                    'sort' => $i,
                ]);
                $savedQuestion->save();
                $keptIds[] = $savedQuestion->id;
            }
            $feedbackForm->questions()->whereNotIn('id', $keptIds)->delete();
            return true;
        });

        if (! $saved) {
            return;
        }

        return redirect()->route('admin.appointment.feedback.forms')->with('success', $this->formId ? 'فرم نظرسنجی ویرایش شد' : 'فرم نظرسنجی ذخیره شد');
    }

    public function render()
    {
        return view('appointmentuser::livewire.admin.feed-back.feedback-form-create', [
            'doctors' => $this->doctors(),
            'services' => $this->services(),
            'places' => $this->places(),
            'types' => FeedbackFormQuestion::types(),
            'optionTypes' => FeedbackFormQuestion::typesWithOptions(),
        ]);
    }
}
