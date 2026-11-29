<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use File;
use Number;
use Str;
class FooterController extends Controller
{

    public function constitution()
    {

        $filePath = public_path('documents/ABFI_constitution.pdf');

        return response()->file($filePath);

    }

    public function cor()
    {
        return view('static.footer.certificate-of-registration');
    }

    public function audit()
    {

        return view('static.footer.audit-index', [
            'categories' => $this->getFinancialAudits(),
        ]);
    }

    public function electionresult(){
        return response()->file(public_path("documents/election-2025-2029.pdf"));
    }
    public function auditShow(string $slug)
    {
        $path = public_path("documents/audit/{$slug}.pdf");
    }

    public function antidoping(){
        return view('under-construction');
    }

    public function selectionprocess(){
        return view('under-construction');
    }

    public function privacy(){
        return view('static.footer.privacy');
    }

    public function tos(){
        return view('static.footer.tos');
    }

    protected function getFinancialAudits()
    {
        $directories = public_path('documents/audit/');

        $formatAuditTitle = function (string $slug): string {
            $parts = explode('-', strtolower($slug));
            $formatted = [];
            $count = count($parts);

            for ($i = 0; $i < $count; $i++) {
                $part = $parts[$i];

                if ($i === 0) {
                    $formatted[] = ucfirst($part);
                } elseif ($part === 'fy') {
                    $formatted[] = 'FY';
                } elseif (
                    ctype_digit($part)
                    && isset($parts[$i + 1])
                    && ctype_digit($parts[$i + 1])
                ) {
                    // Join two consecutive numeric year parts with a hyphen (e.g., 2024-25)
                    $yearRange = $part . '-' . $parts[$i + 1];
                    $i++; // Skip the second year part since it is merged

                    // Append remaining trailing numbers if a range has more segments (e.g., 2024-25-26)
                    while (isset($parts[$i + 1]) && ctype_digit($parts[$i + 1])) {
                        $i++;
                        $yearRange .= '-' . $parts[$i];
                    }

                    $formatted[] = $yearRange;
                } else {
                    $formatted[] = $part;
                }
            }

            return implode(' ', $formatted);
        };

        return collect(File::files($directories))
            ->filter(fn($file) => $file->getExtension() === 'pdf')
            ->sortBy(fn($file) => $file->getCTime())
            ->map(function ($file) use ($formatAuditTitle) {
                $slug = $file->getFilenameWithoutExtension();

                return [
                    'slug' => $slug,
                    'title' => $formatAuditTitle($slug),
                    'href' => url("documents/audit/{$slug}.pdf"),
                    'created_at' => $file->getCTime(),
                    'size' => Number::fileSize($file->getSize())
                ];
            })

            ->sortBy([


                ['created_at', 'asc']
            ])

            ->values();


    }
}
