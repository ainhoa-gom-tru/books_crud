<?php
/* FPDF Table with MySQL
 * Author: Olivier
 * License: FPDF 
 * http://www.fpdf.org/en/script/script14.php
 *
 * IES Virgen del Carmen de Jaén
 * Desarrollo Web en Entorno Servidor 2º DAW
 * Ainhoa Gómez Trujillo
 */

require('model/mysql_table.php');

class PDF extends PDF_MySQL_Table
{
    function Header()
    {
        // Title
        $this->SetFont('Arial', '', 18);
        $this->SetTextColor(46, 134, 222);
        $this->Cell(0, 6, 'Listado de todos los libros', 0, 1, 'C');
        $this->Ln(10);
        // Ensure table header is printed
        parent::Header();
    }

    function Footer()
    {
        // Go to 1.5 cm from bottom
        $this->SetY(-15);
        // Select Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(46, 134, 222);
        // Print centered page number
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }
}


// Connect to database
$pdo = new PDO('mysql:host=localhost;dbname=books_crud;charset=utf8', '', '');

$pdf = new PDF();
$pdf->AddCol('id', 13, 'ID', 'C');
$pdf->AddCol('title', 110, 'Title', 'L');
$pdf->AddCol('author', 45, 'Author', 'L');
$pdf->AddCol('publisher', 70, 'Publisher', 'L');
$pdf->AddCol('pages', 14, 'Pages', 'C');
$prop = array('HeaderColor' => array(46, 134, 222),
    'padding' => 2);
$pdf->AddPage('L');
// First table: output all columns
$pdf->Table($pdo, 'select * from books order by id ASC', $prop);
// http://www.fpdf.org/en/doc/output.htm
// F: save to a local file with the name given by name (may include a path).
$pdf->Output();
?>