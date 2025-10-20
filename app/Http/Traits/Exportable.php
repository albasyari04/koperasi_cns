<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\Response;
// use Maatwebsite\Excel\Facades\Excel;
// use PDF;

trait Exportable
{
    /**
     * Export data to Excel
     *
     * @param mixed $data
     * @param string $filename
     * @param string $exportClass
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportExcel($data, string $filename, string $exportClass = null)
    {
        // Note: Requires maatwebsite/excel package
        // if ($exportClass) {
        //     return Excel::download(new $exportClass($data), $filename . '.xlsx');
        // }

        // return Excel::download(function ($excel) use ($data, $filename) {
        //     $excel->sheet('Sheet1', function ($sheet) use ($data) {
        //         $sheet->fromArray($data);
        //     });
        // }, $filename . '.xlsx');

        // Fallback implementation
        return $this->exportCSV($data, $filename, array_keys(is_array($data) ? $data[0] ?? [] : (array) $data[0] ?? []));
    }

    /**
     * Export data to PDF
     *
     * @param mixed $data
     * @param string $filename
     * @param string $view
     * @param array $additionalData
     * @return \Illuminate\Http\Response
     */
    public function exportPDF($data, string $filename, string $view, array $additionalData = [])
    {
        // Note: Requires barryvdh/laravel-dompdf or similar PDF package
        // $pdf = PDF::loadView($view, array_merge(['data' => $data], $additionalData));
        // return $pdf->download($filename . '.pdf');

        // Fallback: return JSON for now
        return $this->exportJSON($data, $filename);
    }

    /**
     * Export data to CSV
     *
     * @param mixed $data
     * @param string $filename
     * @param array $headers
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportCSV($data, string $filename, array $headers = [])
    {
        $callback = function () use ($data, $headers) {
            $file = fopen('php://output', 'w');

            // Write headers
            if (!empty($headers)) {
                fputcsv($file, $headers);
            }

            // Write data
            foreach ($data as $row) {
                if (is_object($row)) {
                    $row = (array) $row;
                }
                fputcsv($file, $row);
            }

            fclose($file);
        };

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export data to JSON
     *
     * @param mixed $data
     * @param string $filename
     * @return \Illuminate\Http\JsonResponse
     */
    public function exportJSON($data, string $filename)
    {
        return response()->json($data, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.json"',
        ]);
    }

    /**
     * Export data to XML
     *
     * @param mixed $data
     * @param string $filename
     * @param string $rootElement
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportXML($data, string $filename, string $rootElement = 'data')
    {
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><' . $rootElement . '/>');

        $this->arrayToXml($data, $xml);

        return Response::make($xml->asXML(), 200, [
            'Content-Type' => 'application/xml',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.xml"',
        ]);
    }

    /**
     * Convert array to XML
     *
     * @param array $data
     * @param \SimpleXMLElement $xml
     */
    private function arrayToXml($data, &$xml)
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                if (is_numeric($key)) {
                    $key = 'item' . $key;
                }
                $subnode = $xml->addChild($key);
                $this->arrayToXml($value, $subnode);
            } else {
                $xml->addChild("$key", htmlspecialchars("$value"));
            }
        }
    }

    /**
     * Get export filename with timestamp
     *
     * @param string $prefix
     * @return string
     */
    protected function getExportFilename(string $prefix): string
    {
        return $prefix . '_' . date('Y-m-d_H-i-s');
    }

    /**
     * Validate export format
     *
     * @param string $format
     * @return bool
     */
    protected function isValidExportFormat(string $format): bool
    {
        return in_array(strtolower($format), ['excel', 'pdf', 'csv', 'json', 'xml']);
    }
}
