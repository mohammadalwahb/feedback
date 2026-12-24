<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PendingFeedbackStudentsService
{
    /**
     * @param  array{college_id:?int, department_id:?int, semester_id:?int, form_version_id:?int, q:?string}  $filters
     */
    public function paginate(array $filters, int $perPage = 50): LengthAwarePaginator
    {
        return $this->query($filters)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @param  array{college_id:?int, department_id:?int, semester_id:?int, form_version_id:?int, q:?string}  $filters
     */
    public function streamExcel(array $filters): StreamedResponse
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $headers = [
            __('fields.college'),
            __('fields.department'),
            __('fields.semester'),
            __('fields.english_name'),
            __('fields.email'),
        ];

        foreach ($headers as $index => $header) {
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($index + 1).'1', $header);
        }

        $row = 2;
        $this->query($filters)->chunk(200, function ($students) use ($sheet, &$row) {
            foreach ($students as $student) {
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(1).(string) $row, $student->college?->name_en ?? '');
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(2).(string) $row, $student->department?->name_en ?? '');
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(3).(string) $row, $student->semester?->name_en ?? '');
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(4).(string) $row, $student->english_name);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(5).(string) $row, $student->email);
                $row++;
            }
        });

        $writer = new Xlsx($spreadsheet);
        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        $writer->save($tmp);

        return response()->streamDownload(function () use ($tmp) {
            readfile($tmp);
            @unlink($tmp);
        }, 'students-without-feedback.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * @param  array{college_id:?int, department_id:?int, semester_id:?int, form_version_id:?int, q:?string}  $filters
     */
    public function query(array $filters): Builder
    {
        $query = Student::query()
            ->with(['college', 'department', 'semester'])
            ->whereNotExists(function ($sub) use ($filters) {
                $sub->selectRaw('1')
                    ->from('feedback_submissions')
                    ->whereColumn('feedback_submissions.student_id', 'students.id');

                if (! empty($filters['form_version_id'])) {
                    $sub->where('feedback_submissions.feedback_form_version_id', $filters['form_version_id']);
                }
            });

        if (! empty($filters['college_id'])) {
            $query->where('college_id', $filters['college_id']);
        }
        if (! empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }
        if (! empty($filters['semester_id'])) {
            $query->where('semester_id', $filters['semester_id']);
        }
        if (! empty($filters['q'])) {
            $term = '%'.$filters['q'].'%';
            $query->where(function (Builder $inner) use ($term) {
                $inner->where('email', 'like', $term)
                    ->orWhere('english_name', 'like', $term)
                    ->orWhere('kurdish_name', 'like', $term)
                    ->orWhere('arabic_name', 'like', $term);
            });
        }

        return $query
            ->orderBy('college_id')
            ->orderBy('department_id')
            ->orderBy('semester_id')
            ->orderBy('english_name');
    }
}
