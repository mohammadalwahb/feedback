<?php

namespace App\Services;

use App\Enums\FeedbackQuestionType;
use App\Models\FeedbackQuestion;
use App\Models\FeedbackSubmission;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AllFeedbackResponsesExcelExportService
{
    public function streamWorkbook(): StreamedResponse
    {
        $filename = 'all-feedback-responses-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () {
            set_time_limit(0);

            $versionIds = FeedbackSubmission::query()
                ->distinct()
                ->pluck('feedback_form_version_id')
                ->map(fn ($id) => (int) $id)
                ->filter()
                ->values()
                ->all();

            $questions = $versionIds === []
                ? collect()
                : FeedbackQuestion::query()
                    ->withTrashed()
                    ->whereIn('feedback_form_version_id', $versionIds)
                    ->orderBy('feedback_form_version_id')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();

            $questionIds = $questions->pluck('id')->map(fn ($id) => (int) $id)->all();
            /** @var array<int, FeedbackQuestionType> $questionTypesById */
            $questionTypesById = $questions->keyBy('id')->map(fn (FeedbackQuestion $q) => $q->type)->all();

            $headers = array_merge([
                __('reports.excel_college'),
                __('reports.excel_department'),
                __('reports.excel_staff'),
                __('reports.excel_semester'),
                __('reports.excel_subject'),
                __('reports.excel_form'),
                __('reports.excel_form_version'),
                __('reports.excel_submitted_at'),
            ], $questions->map(fn (FeedbackQuestion $q) => $this->questionHeaderText($q))->all());

            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);

            $written = 0;

            FeedbackSubmission::query()
                ->with([
                    'version' => fn ($q) => $q->withTrashed()->with([
                        'form' => fn ($fq) => $fq->withTrashed(),
                    ]),
                    'answers',
                    'staffSubject' => fn ($q) => $q->withTrashed()->with([
                        'college' => fn ($cq) => $cq->withTrashed(),
                        'department' => fn ($dq) => $dq->withTrashed(),
                        'semester' => fn ($sq) => $sq->withTrashed(),
                    ]),
                ])
                ->orderBy('id')
                ->lazyById(500)
                ->each(function (FeedbackSubmission $submission) use ($out, $questionIds, $questionTypesById, &$written) {
                    $staffSubject = $submission->staffSubject;
                    $answers = $submission->answers->keyBy('feedback_question_id');
                    $row = [
                        $staffSubject?->college?->name_en ?? '',
                        $staffSubject?->department?->name_en ?? '',
                        $staffSubject?->instructor_name ?? '',
                        $staffSubject?->semester?->name_en ?? '',
                        $staffSubject?->subject_name ?? '',
                        $submission->version?->form?->title_en ?? '',
                        $submission->version?->version_number ?? '',
                        $submission->submitted_at?->format('Y-m-d H:i:s') ?? '',
                    ];

                    foreach ($questionIds as $questionId) {
                        $value = $answers->get($questionId)?->value;
                        $text = '';
                        if (is_array($value)) {
                            $type = $questionTypesById[$questionId] ?? null;
                            $text = $type instanceof FeedbackQuestionType
                                ? $this->formatAnswerCell($type, $value)
                                : (string) json_encode($value, JSON_UNESCAPED_UNICODE);
                        }
                        $row[] = $text;
                    }

                    fputcsv($out, $row);
                    $written++;
                    if ($written % 200 === 0) {
                        fflush($out);
                    }
                });

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function questionHeaderText(FeedbackQuestion $q): string
    {
        $parts = collect([$q->label_en, $q->label_ku, $q->label_ar])
            ->filter(fn ($x) => filled($x))
            ->unique()
            ->values()
            ->all();

        return $parts === [] ? ('Q#'.$q->id) : implode(' / ', $parts);
    }

    /**
     * @param  array<string, mixed>  $value
     */
    protected function formatAnswerCell(FeedbackQuestionType $type, array $value): string
    {
        return match ($type) {
            FeedbackQuestionType::Likert5 => isset($value['v']) ? (string) $value['v'] : '',
            FeedbackQuestionType::YesNo => array_key_exists('v', $value)
                ? ($value['v'] ? __('student.yes') : __('student.no'))
                : '',
            FeedbackQuestionType::MultipleChoice => isset($value['v']) ? (string) $value['v'] : '',
            FeedbackQuestionType::Text, FeedbackQuestionType::Note => isset($value['t']) ? (string) $value['t'] : '',
        };
    }
}
