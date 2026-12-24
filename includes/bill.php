<?php
require_once ROOT . '/lib/fpdf/fpdf.php';

const PAYMENT_METHODS = ['Cash', 'Card', 'UPI'];

// Saves the bill and its PDF, clears the table, and returns the bill number.
function save_bill(string $tableNo, array $items, int $total, string $method): string
{
    $billNo = next_bill_number();
    while (true) {
        try {
            db_run('INSERT INTO bill (bid, date, total_amount, tid, Bill_name, P_Method) VALUES (?, ?, ?, ?, ?, ?)',
                [$billNo, date('j/F/Y'), $total, $tableNo, $billNo . '.pdf', $method]);
            break;
        } catch (mysqli_sql_exception $error) {
            if (!is_duplicate($error)) {
                throw $error;
            }
            $billNo = next_bill_number();
        }
    }

    if (file_put_contents(ROOT . "/storage/bills/$billNo.pdf", bill_pdf($billNo, $tableNo, $items, $total, $method)) === false) {
        db_run('DELETE FROM bill WHERE bid = ?', [$billNo]);
        throw new RuntimeException('Could not write to storage/bills');
    }

    // Only remove what was paid for. Anything added in the meantime stays on the table.
    foreach ($items as $item) {
        db_run('DELETE FROM cart WHERE oder_id = ?', [$item['oder_id']]);
    }
    return $billNo;
}

// Year, month and day, then a count for the day: B261224-001
function next_bill_number(): string
{
    $prefix = 'B' . date('ymd') . '-';
    $last = db_one('SELECT MAX(CAST(SUBSTRING(bid, 9) AS UNSIGNED)) AS n FROM bill WHERE bid LIKE ?', [$prefix . '%']);
    return $prefix . str_pad((string) ((int) $last['n'] + 1), 3, '0', STR_PAD_LEFT);
}

function pdf_text(string $text): string
{
    // The built-in PDF fonts only cover Western European characters.
    return iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $text) ?: '';
}

function bill_pdf(string $billNo, string $tableNo, array $items, int $total, string $method): string
{
    // A receipt-sized page that grows with the number of items.
    $pdf = new FPDF('P', 'mm', [80, 82 + 6 * count($items)]);
    $pdf->SetMargins(6, 6, 6);
    $pdf->SetAutoPageBreak(false);
    $pdf->SetTitle(APP_NAME . ' bill ' . $billNo);
    $pdf->AddPage();

    $pdf->SetFont('Helvetica', 'B', 15);
    $pdf->Cell(0, 8, pdf_text(APP_NAME), 0, 1, 'C');
    $pdf->SetFont('Helvetica', '', 7.5);
    $pdf->MultiCell(0, 4, pdf_text(APP_ADDRESS), 0, 'C');
    $pdf->Ln(3);

    $pdf->SetFont('Helvetica', '', 9);
    $pdf->Cell(40, 5, pdf_text("Bill: $billNo"));
    $pdf->Cell(0, 5, pdf_text("Table: $tableNo"), 0, 1, 'R');
    $pdf->Cell(0, 5, date('j M Y, g:i a'), 0, 1);
    $pdf->Ln(2);

    $pdf->SetFont('Helvetica', 'B', 9);
    $pdf->Cell(33, 7, 'Item', 'TB');
    $pdf->Cell(9, 7, 'Qty', 'TB', 0, 'R');
    $pdf->Cell(12, 7, 'Price', 'TB', 0, 'R');
    $pdf->Cell(14, 7, 'Amount', 'TB', 1, 'R');
    $pdf->SetFont('Helvetica', '', 9);
    foreach ($items as $item) {
        $pdf->Cell(33, 6, pdf_text($item['item_name']));
        $pdf->Cell(9, 6, $item['quantity'], 0, 0, 'R');
        $pdf->Cell(12, 6, $item['price'], 0, 0, 'R');
        $pdf->Cell(14, 6, $item['quantity'] * $item['price'], 0, 1, 'R');
    }
    $pdf->SetFont('Helvetica', 'B', 12);
    $pdf->Cell(34, 10, 'Total', 'T');
    $pdf->Cell(34, 10, 'Rs. ' . number_format($total), 'T', 1, 'R');
    $pdf->SetFont('Helvetica', '', 9);
    if ($method !== '') {
        $pdf->Cell(0, 5, "Paid by $method", 0, 1);
    }
    $pdf->Ln(2);
    $pdf->Cell(0, 5, 'Thank you for dining with us', 0, 1, 'C');
    return $pdf->Output('S');
}
