<?php
/**
 * Simple 1D barcode (Code 39 subset) rendered as SVG data URI.
 * Returns a GD image resource (Code39).
 */
class BarcodeGenerator
{
    private array $code39 = [
        '0'=>'101001101101','1'=>'110100101011','2'=>'101100101011','3'=>'110110010101',
        '4'=>'101001101011','5'=>'110100110101','6'=>'101100110101','7'=>'101001011011',
        '8'=>'110100101101','9'=>'101100101101','A'=>'110101001011','B'=>'101101001011',
        'C'=>'110110100101','D'=>'101011001011','E'=>'110101100101','F'=>'101101100101',
        'G'=>'101010011011','H'=>'110101001101','I'=>'101101001101','J'=>'101010100111',
        'K'=>'110101010011','L'=>'101101010011','M'=>'110110101001','N'=>'101011010011',
        'O'=>'110101101001','P'=>'101101101001','Q'=>'101010110011','R'=>'110101011001',
        'S'=>'101101011001','T'=>'101010101101','U'=>'110101010110','V'=>'101101010110',
        'W'=>'110110101010','X'=>'101011010110','Y'=>'110101101010','Z'=>'101010110110',
        '-'=>'110101011010','.'=>'101101011010',' '=>'100101101101','*'=>'100101101101',
    ];

    public function render(string $text, int $height = 60): string
    {
        $text = strtoupper($text);
        $enc = '*' . implode('', str_split($text)) . '*';
        $bars = '';
        foreach (str_split($enc) as $c) {
            $bars .= ($this->code39[$c] ?? '') . '0';
        }
        $width = strlen($bars) * 2 + 20;
        $img = imagecreatetruecolor($width, $height + 20);
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);
        imagefill($img, 0, 0, $white);
        $x = 10;
        foreach (str_split($bars) as $i => $b) {
            if ($b === '1') {
                imagefilledrectangle($img, $x, 5, $x + 1, $height, $black);
            }
            $x += 2;
        }
        imagestring($img, 3, 10, $height + 2, $text, $black);
        ob_start();
        imagepng($img);
        return 'data:image/png;base64,' . base64_encode(ob_get_clean());
    }
}
