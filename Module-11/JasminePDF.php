<?php
/*
 * Name: Jasmine Fontus
 * Course: CSD-440
 * Assignment: Module 11
 * Purpose: Generate a PDF report containing all makeup
 * inventory records from the Module 8 database.
 */

require_once __DIR__ . '/vendor/autoload.php';

// Connect to the database.
$conn = new mysqli(
    "127.0.0.1",
    getenv("DB_USER"),
    getenv("DB_PASSWORD"),
    "baseball_01"
);

// Check the database connection.
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Retrieve all makeup inventory records.
$sql = "SELECT * FROM makeup_inventory ORDER BY product_id";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}

// Create a custom PDF class.
class MakeupPDF extends FPDF
{
    // Display the page header.
    function Header()
    {
        $this->SetFont('Arial', 'B', 18);
        $this->SetTextColor(150, 60, 100);
        $this->Cell(0, 10, 'Jasmine Makeup Inventory', 0, 1, 'C');

        $this->SetFont('Arial', '', 11);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 8, 'CSD-440 - Module 11', 0, 1, 'C');
        $this->Ln(5);

        // Display the table column headings.
        $this->SetFillColor(245, 210, 225);
        $this->SetFont('Arial', 'B', 10);

        $this->Cell(15, 10, 'ID', 1, 0, 'C', true);
        $this->Cell(55, 10, 'Product Name', 1, 0, 'C', true);
        $this->Cell(40, 10, 'Brand', 1, 0, 'C', true);
        $this->Cell(40, 10, 'Category', 1, 0, 'C', true);
        $this->Cell(20, 10, 'Price', 1, 0, 'C', true);
        $this->Cell(20, 10, 'Quantity', 1, 1, 'C', true);
    }

    // Display the page footer.
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 9);
        $this->SetTextColor(100, 100, 100);

        $this->Cell(
            0, 10,
            'Jasmine Fontus | Page ' . $this->PageNo(),
            0, 0, 'C'
        );
    }
}

// Create the PDF document.
$pdf = new MakeupPDF();
$pdf->SetAutoPageBreak(true, 20);
$pdf->AddPage();
$pdf->SetFont('Arial', '', 9);

// Display every record from the database.
while ($row = $result->fetch_assoc()) {
    $pdf->Cell(15, 10, $row['product_id'], 1, 0, 'C');
    $pdf->Cell(55, 10, $row['product_name'], 1);
    $pdf->Cell(40, 10, $row['brand'], 1);
    $pdf->Cell(40, 10, $row['category'], 1);

    $pdf->Cell(
        20, 10,
        '$' . number_format($row['price'], 2),
        1, 0, 'C'
    );

    $pdf->Cell(20, 10, $row['quantity'], 1, 1, 'C');
}

// Close the database connection.
$conn->close();

// Generate and display the PDF.
$pdf->Output('I', 'JasmineMakeupInventory.pdf');