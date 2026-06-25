<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Maatwebsite\Excel\Events\AfterSheet;

class ReportExport implements FromArray, WithEvents
{
    public function array(): array
    {
        $data = [];

        $months = [
            1  => 'JANUARI',
            2  => 'FEBRUARI',
            3  => 'MARET',
            4  => 'APRIL',
            5  => 'MEI',
            6  => 'JUNI',
            7  => 'JULI',
            8  => 'AGUSTUS',
            9  => 'SEPTEMBER',
            10 => 'OKTOBER',
            11 => 'NOVEMBER',
            12 => 'DESEMBER',
        ];

        foreach ($months as $monthNumber => $monthName) {

            // JUDUL
            $data[] = ["LAPORAN PENJUALAN BULAN {$monthName}"];

            // HEADER
            $data[] = [
                'No',
                'ID Order',
                'Customer',
                'Produk',
                'Jumlah',
                'Total Harga',
                'Status Order',
                'Status Pembayaran',
                'Tanggal'
            ];

            $orders = Order::with(['user', 'product'])
                ->whereMonth('created_at', $monthNumber)
                ->orderBy('created_at', 'asc')
                ->get();

            if ($orders->count() > 0) {

                $no = 1;

                foreach ($orders as $order) {

                    $data[] = [
                        $no++,
                        $order->id,
                        $order->user->name ?? '-',
                        $order->product->name ?? '-',
                        $order->quantity,
                        'Rp ' . number_format($order->total_price, 0, ',', '.'),
                        ucfirst($order->status),
                        ucfirst($order->payment_status),
                        $order->created_at->format('d-m-Y')
                    ];
                }

            } else {

                $data[] = [
                    '-', '-', '-', 'Tidak ada data', '-', '-', '-', '-', '-'
                ];
            }

            // SPASI
            $data[] = [''];
            $data[] = [''];
        }

        return $data;
    }

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function(AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // AUTO SIZE
                foreach (range('A', 'I') as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }

                // ALIGNMENT SEMUA TENGAH
                $sheet->getStyle('A:I')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                // LOOP STYLE
                for ($row = 1; $row <= 500; $row++) {

                    $value = $sheet->getCell('A' . $row)->getValue();

                    // JUDUL
                    if (str_contains((string)$value, 'LAPORAN PENJUALAN BULAN')) {

                        $sheet->mergeCells("A{$row}:I{$row}");

                        $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                            'font' => [
                                'bold' => true,
                                'size' => 16,
                            ],
                            'alignment' => [
                                'horizontal' => Alignment::HORIZONTAL_CENTER,
                                'vertical' => Alignment::VERTICAL_CENTER,
                            ],
                        ]);

                        $sheet->getRowDimension($row)->setRowHeight(28);
                    }

                    // HEADER TABEL
                    if ($value == 'No') {

                        $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                            'font' => [
                                'bold' => true,
                            ],
                            'borders' => [
                                'allBorders' => [
                                    'borderStyle' => Border::BORDER_THIN,
                                ],
                            ],
                            'alignment' => [
                                'horizontal' => Alignment::HORIZONTAL_CENTER,
                                'vertical' => Alignment::VERTICAL_CENTER,
                            ],
                        ]);
                    }

                    // ISI TABEL
                    if (is_numeric($value)) {

                        $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                            'borders' => [
                                'allBorders' => [
                                    'borderStyle' => Border::BORDER_THIN,
                                ],
                            ],
                            'alignment' => [
                                'horizontal' => Alignment::HORIZONTAL_CENTER,
                                'vertical' => Alignment::VERTICAL_CENTER,
                            ],
                        ]);
                    }
                }
            },
        ];
    }
}