<?php
/**
 * Minimal QR Code generator (byte mode, error correction L).
 * Based on the compact public-domain QR algorithm.
 * Returns a GD image resource.
 */
class QRCodeGenerator
{
    private array $modules;
    private int $size;
    private int $version;
    private const ECC_CODEWORDS = [7, 10, 15, 20, 26, 18, 20, 24, 30, 18, 20, 24, 26, 30];
    private const TOTAL_CODEWORDS = [26, 44, 70, 100, 134, 86, 98, 118, 150, 106, 122, 140, 158, 180];

    public function __construct(private string $data, private int $eccLevel = 1) {}

    public function render(int $pixelSize = 4, int $margin = 4)
    {
        $this->encode();
        $count = count($this->modules);
        $dim = $count + $margin * 2;
        $img = imagecreatetruecolor($dim * $pixelSize, $dim * $pixelSize);
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);
        imagefill($img, 0, 0, $white);
        for ($r = 0; $r < $count; $r++) {
            for ($c = 0; $c < $count; $c++) {
                if ($this->modules[$r][$c]) {
                    imagefilledrectangle($img, ($c + $margin) * $pixelSize, ($r + $margin) * $pixelSize,
                        ($c + $margin + 1) * $pixelSize - 1, ($r + $margin + 1) * $pixelSize - 1, $black);
                }
            }
        }
        return $img;
    }

    private function encode(): void
    {
        $bytes = array_map('ord', str_split($this->data));
        $len = count($bytes);
        // Choose version (1..10) by capacity (byte mode, ECC level index)
        $version = 1;
        for ($v = 1; $v <= 10; $v++) {
            $cap = self::TOTAL_CODEWORDS[$v - 1] - self::ECC_CODEWORDS[$v - 1];
            if ($cap * 8 >= $len * 8 + 20) { $version = $v; break; }
            $version = $v;
        }
        $this->version = $version;
        $bits = $this->buildDataBits($bytes, $len, $version);
        $ec = self::ECC_CODEWORDS[$version - 1];
        $total = self::TOTAL_CODEWORDS[$version - 1];
        $dataCw = $total - $ec;
        $bytesArr = $this->bitsToBytes($bits, $dataCw);
        $rs = $this->reedSolomon($bytesArr, $dataCw, $ec);
        $all = array_merge($bytesArr, $rs);
        $this->placeModules($all, $version);
    }

    private function buildDataBits(array $bytes, int $len, int $version): string
    {
        $bits = '';
        $bits .= str_pad(decbin(4), 4, '0', STR_PAD_LEFT); // byte mode
        $lenBits = $version <= 9 ? 8 : 16;
        $bits .= str_pad(decbin($len), $lenBits, '0', STR_PAD_LEFT);
        foreach ($bytes as $b) {
            $bits .= str_pad(decbin($b), 8, '0', STR_PAD_LEFT);
        }
        $bits .= '0000'; // terminator
        while (strlen($bits) % 8 !== 0) $bits .= '0';
        return $bits;
    }

    private function bitsToBytes(string $bits, int $dataCw): array
    {
        $out = [];
        $chunks = str_split($bits, 8);
        foreach ($chunks as $ch) {
            $out[] = bindec($ch);
        }
        while (count($out) < $dataCw) {
            $out[] = 0xEC;
            if (count($out) < $dataCw) $out[] = 0x11;
        }
        return array_slice($out, 0, $dataCw);
    }

    private function reedSolomon(array $data, int $dataLen, int $ecLen): array
    {
        $gen = $this->rsGenerator($ecLen);
        $res = array_fill(0, $ecLen, 0);
        foreach ($data as $byte) {
            $factor = $byte ^ array_shift($res);
            array_push($res, 0);
            foreach ($gen as $i => $g) {
                $res[$i] ^= $this->gfMul($g, $factor);
            }
        }
        return $res;
    }

    private function rsGenerator(int $ecLen): array
    {
        $gen = [1];
        for ($i = 0; $i < $ecLen; $i++) {
            $new = [0];
            foreach ($gen as $c) $new[] = $c;
            for ($j = 0; $j < count($gen); $j++) {
                $new[$j] ^= $this->gfMul($gen[$j], 0x02);
            }
            $gen = array_slice($new, 0, $ecLen);
        }
        return $gen;
    }

    private function gfMul(int $a, int $b): int
    {
        $p = 0;
        for ($i = 7; $i >= 0; $i--) {
            $p = ($p << 1) ^ (($p >> 7) * 0x11D);
            $p ^= (($b >> $i) & 1) * $a;
        }
        return $p & 0xFF;
    }

    private function placeModules(array $codewords, int $version): void
    {
        $size = 17 + $version * 4;
        $this->size = $size;
        $m = array_fill(0, $size, array_fill(0, $size, false));
        // Finder patterns
        $this->placeFinder($m, 0, 0);
        $this->placeFinder($m, $size - 7, 0);
        $this->placeFinder($m, 0, $size - 7);
        // Timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            $m[6][$i] = $m[$i][6] = ($i % 2 === 0);
        }
        // Data placement (zigzag)
        $bits = [];
        foreach ($codewords as $cw) {
            for ($b = 7; $b >= 0; $b--) $bits[] = ($cw >> $b) & 1;
        }
        $idx = 0;
        $col = $size - 1;
        $up = true;
        while ($col > 0) {
            if ($col === 6) $col--;
            for ($i = 0; $i < $size; $i++) {
                $row = $up ? $size - 1 - $i : $i;
                for ($c = 0; $c < 2; $c++) {
                    $cc = $col - $c;
                    if (!$this->isReserved($m, $row, $cc, $size)) {
                        $m[$row][$cc] = ($bits[$idx] ?? 0) === 1;
                        $idx++;
                    }
                }
            }
            $col -= 2;
            $up = !$up;
        }
        $this->modules = $m;
    }

    private function isReserved(array $m, int $r, int $c, int $size): bool
    {
        if ($r < 8 && $c < 8) return true;
        if ($r < 8 && $c >= $size - 8) return true;
        if ($r >= $size - 8 && $c < 8) return true;
        if ($r === 6 || $c === 6) return true;
        return false;
    }

    private function placeFinder(array &$m, int $r, int $c): void
    {
        for ($i = -1; $i <= 7; $i++) {
            for ($j = -1; $j <= 7; $j++) {
                $rr = $r + $i; $cc = $c + $j;
                if ($rr < 0 || $cc < 0 || $rr >= $this->size || $cc >= $this->size) continue;
                $m[$rr][$cc] = ($i >= 0 && $i <= 6 && $j >= 0 && $j <= 6 &&
                    ($i === 0 || $i === 6 || $j === 0 || $j === 6 || ($i >= 2 && $i <= 4 && $j >= 2 && $j <= 4)));
            }
        }
    }
}
