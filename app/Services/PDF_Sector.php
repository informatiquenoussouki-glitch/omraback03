<?php

class PDF_Sector extends \FPDF
{
    function Sector($xc, $yc, $r, $a, $b, $style='F', $cw=true)
    {
        $d0 = $a;
        $d1 = $b;
        $d = $d1 - $d0;

        if ($cw) {
            $a0 = deg2rad(-$d0);
            $a1 = deg2rad(-$d1);
        } else {
            $a0 = deg2rad($d0);
            $a1 = deg2rad($d1);
        }

        $k = $this->k;
        $hp = $this->h;

        $xc *= $k;
        $yc = ($hp - $yc) * $k;

        $r *= $k;

        $this->_out(sprintf('%.2F %.2F m', $xc, $yc));

        $this->_Arc($xc, $yc, $r, $a0, $a1);

        if ($style == 'F')
            $op = 'f';
        else
            $op = 'S';

        $this->_out($op);
    }

    function _Arc($x, $y, $r, $a, $b)
    {
        $k = $this->k;
        $hp = $this->h;

        $a0 = $a;
        $a1 = $b;

        $x0 = $x + $r * cos($a0);
        $y0 = $y + $r * sin($a0);

        $x1 = $x + $r * cos($a1);
        $y1 = $y + $r * sin($a1);

        $this->_out(sprintf('%.2F %.2F l', $x0, $y0));
        $this->_out(sprintf('%.2F %.2F l', $x1, $y1));
    }
}
