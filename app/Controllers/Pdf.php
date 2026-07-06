<?php

namespace App\Controllers;

use Dompdf\Dompdf;

class Pdf extends BaseController
{
    public function index()
    {
        $checkout = session()->get('checkout');

        if (!$checkout) {
            return redirect()->to('/checkout');
        }

        $html = view('pdf/nota', [
            'checkout' => $checkout
        ]);

        $dompdf = new Dompdf();

        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');

        $dompdf->render();

        $dompdf->stream('Nota_Burjo.pdf', [
            'Attachment' => false
        ]);
    }
}