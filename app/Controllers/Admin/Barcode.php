<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Barcode extends BaseController
{
    public function generate($barcode)
    {
        // Load composer autoload
        require_once ROOTPATH . 'vendor/autoload.php';
        
        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
        
        // Set header untuk output image
        header('Content-Type: image/png');
        header('Content-Disposition: inline; filename="barcode-' . $barcode . '.png"');
        header('Cache-Control: max-age=3600');
        
        // Generate barcode CODE 128
        echo $generator->getBarcode($barcode, $generator::TYPE_CODE_128, 2, 50);
        exit;
    }
}