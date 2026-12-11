<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** GET /admin/leads — list of leads and CSV export (protected by the admin.basic middleware). */
class LeadAdminController extends Controller
{
    private const COLUMNS = ['date', 'lang', 'product', 'volume', 'city', 'name', 'company', 'phone', 'regular', 'comment', 'page', 'ip'];

    public function index(Request $request): Response
    {
        if ($request->has('download')) {
            return $this->csv();
        }

        return response()
            ->view('admin.leads', ['leads' => Lead::latest('id')->get(), 'columns' => self::COLUMNS])
            ->header('X-Robots-Tag', 'noindex');
    }

    /** Excel-friendly CSV: UTF-8 BOM, ";" separator, formulas neutralised (CSV injection). */
    private function csv(): Response
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, self::COLUMNS, ';');
            foreach (Lead::orderBy('id')->cursor() as $lead) {
                $row = [];
                foreach (self::COLUMNS as $c) {
                    $v = (string) match ($c) {
                        'date' => $lead->created_at?->format('Y-m-d H:i:s'),
                        'regular' => $lead->regular ? 'yes' : 'no',
                        default => $lead->{$c},
                    };
                    // phone is always "+" and digits (normalised on save), so it is left as is
                    $row[] = $c !== 'phone' && preg_match('/^[=\-+@\t\r]/', $v) ? "'$v" : $v;
                }
                fputcsv($out, $row, ';');
            }
            fclose($out);
        }, 'meritkvars-leads.csv', ['Content-Type' => 'text/csv; charset=utf-8']);
    }
}
