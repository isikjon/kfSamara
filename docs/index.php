<?php

// paths
define('__SITE_PATH',	realpath(dirname(__FILE__)) . '/../');
define('__HELPERS',		__SITE_PATH . 'includes/helpers/');
define('__LOGS',		__SITE_PATH . '../logs/');

// include classes
require __HELPERS . 'common.php';
require __HELPERS . 'helper.php';
require __HELPERS . 'logs.php';

require_once '../plugins/vendor/autoload.php';


// prepare
$data = $_GET['data'];
if (empty($data)) exit;

$data = base64_decode($data);
$data = urldecode($data);
if (empty($data)) exit;

$data = json_decode($data);
if (empty($data)) exit;

$type = $_GET['type'];
$type = empty($type) ? 'alerts' : $type;


// start
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\Style\TablePosition;

$phpWord = new \PhpOffice\PhpWord\PhpWord();
$section = $phpWord->addSection();

$section->addText($data->n, array('size' => 16, 'bold' => true));

$section->addTextBreak(1);

$tableName = 'table';
$tableStyle = array('borderSize' => 1, 'borderColor' => '000000');
$cellStyle = array('valign' => 'center');
$fontStyle = array('bold' => true);

$phpWord->addTableStyle($tableName, $tableStyle);
$table = $section->addTable($tableName);

$date = date('d-m-Y');
$filename = 'sklad';

switch ($type) {
	case 'alerts':
		$filename = 'Сигналы';
		$cellWidthName = 5000;
		$cellWidthQuantity = 2500;
		$cellWidthSeparator = 500;
		$len = sizeof($data->i);
		for ($i = 0; $i < $len; $i++) {
			$table->addRow();
			$table->addCell($cellWidthName)->addText($data->i[$i]->n);
			$table->addCell($cellWidthQuantity)->addText("{$data->i[$i]->q} {$data->i[$i]->t} / {$data->i[$i]->m} {$data->i[$i]->t}");
			$table->addCell($cellWidthSeparator)->addText(" ");
			$i++;
			if ($i >= $len) {
				$table->addCell($cellWidthName)->addText(' ');
			$table->addCell($cellWidthQuantity)->addText(' ');
			} else {
				$table->addCell($cellWidthName)->addText($data->i[$i]->n);
				$table->addCell($cellWidthQuantity)->addText("{$data->i[$i]->q} {$data->i[$i]->t} / {$data->i[$i]->m} {$data->i[$i]->t}");
			}
		}
		break;
	case 'request':
		$filename = 'Заявка';
		$cellWidthName = 5000;
		$cellWidthQuantity = 3500;
		$cellWidthSeparator = 500;
		$len = sizeof($data->i);
		for ($i = 0; $i < $len; $i++) {
			$table->addRow();
			$table->addCell($cellWidthName)->addText($data->i[$i]->n);
			$table->addCell($cellWidthQuantity)->addText("{$data->i[$i]->q} {$data->i[$i]->t} ({$data->i[$i]->p} ₽)");
			$table->addCell($cellWidthSeparator)->addText(" ");
			$i++;
			if ($i >= $len) {
				$table->addCell($cellWidthName)->addText(' ');
			$table->addCell($cellWidthQuantity)->addText(' ');
			} else {
				$table->addCell($cellWidthName)->addText($data->i[$i]->n);
				$table->addCell($cellWidthQuantity)->addText("{$data->i[$i]->q} {$data->i[$i]->t} ({$data->i[$i]->p} ₽)");
			}
		}
		break;
	default:
		exit;
}

header('Content-Description: File Transfer');
header("Content-Disposition: attachment; filename=\"{$filename}-${date}.docx\"");
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Transfer-Encoding: binary');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Expires: 0');
 
$objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
$objWriter->save("php://output");

?>