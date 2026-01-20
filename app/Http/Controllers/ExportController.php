<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Customer;
use App\Models\PainPoint;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class ExportController extends Controller
{
    public function exportCustomers()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Name');
        $sheet->setCellValue('B1', 'Business Name');
        $sheet->setCellValue('C1', 'Email');
        $sheet->setCellValue('D1', 'Phone');
        $sheet->setCellValue('E1', 'Category');
        $sheet->setCellValue('F1', 'Type');
        $sheet->setCellValue('G1', 'Created At');

        $sheet->getStyle('A1:G1')->getFont()->setBold(true);

        $customers = Customer::query()->orderBy('created_at', 'desc')->get();
        $row = 2;

        foreach ($customers as $customer) {
            $sheet->setCellValue("A{$row}", $customer->name);
            $sheet->setCellValue("B{$row}", $customer->business_name);
            $sheet->setCellValue("C{$row}", $customer->email);
            $sheet->setCellValue("D{$row}", $customer->phone);
            $sheet->setCellValue("E{$row}", ucfirst($customer->category));
            $sheet->setCellValue("F{$row}", ucfirst($customer->type));
            $sheet->setCellValue("G{$row}", $customer->created_at->format('Y-m-d H:i:s'));
            $row++;
        }

        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'customers_' . now()->format('Y-m-d_His') . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), $filename);

        $writer->save($tempFile);

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }

    public function exportPainPoints()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Customer Name');
        $sheet->setCellValue('B1', 'Business Name');
        $sheet->setCellValue('C1', 'Pain Point');
        $sheet->setCellValue('D1', 'Interaction Date');
        $sheet->setCellValue('E1', 'Notes');

        $sheet->getStyle('A1:E1')->getFont()->setBold(true);

        $painPoints = PainPoint::query()
            ->with('customer')
            ->orderBy('interaction_date', 'desc')
            ->get();
        $row = 2;

        foreach ($painPoints as $painPoint) {
            $sheet->setCellValue("A{$row}", $painPoint->customer->name);
            $sheet->setCellValue("B{$row}", $painPoint->customer->business_name);
            $sheet->setCellValue("C{$row}", $painPoint->pain_point);
            $sheet->setCellValue("D{$row}", \Carbon\Carbon::parse($painPoint->interaction_date)->format('Y-m-d'));
            $sheet->setCellValue("E{$row}", $painPoint->notes);
            $row++;
        }

        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'pain_points_' . now()->format('Y-m-d_His') . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), $filename);

        $writer->save($tempFile);

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }

    public function exportAddresses()
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText(
            'DO2-CRMS Address Book',
            ['bold' => true, 'size' => 16]
        );
        $section->addTextBreak(1);

        $addresses = Address::query()
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->get();

        $counter = 1;
        foreach ($addresses as $address) {
            $customer = $address->customer;

            $text = "{$counter}. ";

            if ($customer->business_name) {
                $text .= $customer->name . ', ' . $customer->business_name;
            } else {
                $text .= $customer->name;
            }

            if ($address->label) {
                $text .= ' (' . $address->label . ')';
            }

            $text .= ', ' . $address->address;

            if ($customer->email) {
                $text .= ', ' . $customer->email;
            }

            if ($customer->phone) {
                $text .= ', ' . $customer->phone;
            }

            $section->addText($text);
            $section->addTextBreak(1);

            $counter++;
        }

        $filename = 'addresses_' . now()->format('Y-m-d_His') . '.docx';
        $tempFile = tempnam(sys_get_temp_dir(), $filename);

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($tempFile);

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }
}
