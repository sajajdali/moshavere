<?php

namespace Modules\AppointmentUser\app\Services;

use Modules\AppointmentUser\app\Models\FeedbackFormQuestion;

class FeedbackAnswerValue
{
    /**
     * @return array{0: bool, 1: ?string, 2: ?string} [معتبر؟، مقدار قابل ذخیره، پیام خطا]
     */
    public static function clean(FeedbackFormQuestion $question, mixed $value): array
    {
        $empty = $value === null || $value === '' || $value === [];
        if ($empty) {
            return $question->required ? [false, null, 'این پرسش الزامی است.'] : [true, null, null];
        }

        $options = $question->options ?? [];

        switch ($question->type) {
            case FeedbackFormQuestion::TYPE_TEXT:
            case FeedbackFormQuestion::TYPE_TEXTAREA:
                if (! is_string($value)) {
                    return [false, null, 'پاسخ نامعتبر است.'];
                }
                $limit = $question->type === FeedbackFormQuestion::TYPE_TEXT ? 255 : 2000;

                $text = mb_substr(trim(strip_tags($value)), 0, $limit);
                if ($text === '' && $question->required) {
                    return [false, null, 'این پرسش الزامی است.'];
                }

                return [true, $text === '' ? null : $text, null];

            case FeedbackFormQuestion::TYPE_SELECT:
            case FeedbackFormQuestion::TYPE_RADIO:
                return is_string($value) && in_array($value, $options, true)
                    ? [true, $value, null]
                    : [false, null, 'گزینه انتخاب شده نامعتبر است.'];

            case FeedbackFormQuestion::TYPE_CHECKBOX:
                if (! is_array($value) || array_filter($value, fn ($option) => ! in_array($option, $options, true))) {
                    return [false, null, 'گزینه های انتخاب شده نامعتبر است.'];
                }

                return [true, json_encode(array_values(array_unique($value)), JSON_UNESCAPED_UNICODE), null];

            case FeedbackFormQuestion::TYPE_RATING:
                $rate = is_string($value) || is_int($value) ? filter_var($value, FILTER_VALIDATE_INT) : false;

                return $rate !== false && $rate >= 1 && $rate <= 5
                    ? [true, (string) $rate, null]
                    : [false, null, 'امتیاز باید بین ۱ تا ۵ باشد.'];
        }

        return [false, null, 'نوع پرسش نامعتبر است.'];
    }
}
