<?php

namespace App\Console\Commands;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateUserGuidePdf extends Command
{
    protected $signature = 'docs:user-guide
                            {--output=docs/Student-Feedback-User-Guide.pdf : Relative path under the project root}';

    protected $description = 'Generate the Student Feedback complete user guide PDF';

    public function handle(): int
    {
        $relative = ltrim(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, (string) $this->option('output')), DIRECTORY_SEPARATOR);
        $fullPath = base_path($relative);

        File::ensureDirectoryExists(dirname($fullPath));

        $pdf = Pdf::loadView('docs.user_guide_pdf', [
            'version' => '1.0',
            'generatedAt' => now()->format('Y-m-d'),
        ])->setPaper('a4', 'portrait');

        $pdf->save($fullPath);

        $this->info('User guide written to: '.$fullPath);

        return self::SUCCESS;
    }
}
