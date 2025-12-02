<?php

namespace App\Services;

require base_path('vendor/setasign/fpdf/fpdf.php');

class MonthlyReportGenerator
{
    public static function generate($data)
    {
        // ==============================
        //   RÉCUPÉRATION DES DONNÉES
        // ==============================
        $year   = $data->year;
        $month  = $data->month;
        $omras  = $data->omras ?? [];
        $global = $data->global_stats ?? null;

        // 🎨 Couleurs modernes
        $beige     = [245, 242, 236];
        $grisClair = [235, 235, 235];
        $bordure   = [210, 210, 210];

        // ==============================
        //   INIT PDF
        // ==============================
        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetMargins(10, 10);
        $pdf->SetFont('Arial', '', 12);

        // ==============================
        //   BANDEAU SUPÉRIEUR
        // ==============================
        $pdf->SetFillColor($beige[0], $beige[1], $beige[2]);
        $pdf->Rect(0, 0, 210, 25, "F");

        // LOGO
        $logoPath = public_path("images/noussouki_logo.png");
        if (file_exists($logoPath)) {
            $pdf->Image($logoPath, 160, 5, 35);
        }

        $pdf->Ln(15);

        // ==============================
        //   TITRE PRINCIPAL
        // ==============================
        $pdf->SetFillColor($grisClair[0], $grisClair[1], $grisClair[2]);
        $pdf->Rect(10, 28, 190, 12, "F");

        $pdf->SetY(30);
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, utf8_decode("Rapport Mensuel – $month / $year"), 0, 1, "C");

        $pdf->Ln(8);

        // ==============================
        //   STATISTIQUES GLOBALES
        // ==============================
        if ($global) {
            $pdf->SetFont('Arial', 'B', 14);
            $pdf->SetFillColor($beige[0], $beige[1], $beige[2]);
            $pdf->Rect(10, $pdf->GetY(), 190, 9, "F");

            $pdf->Cell(0, 10, utf8_decode("Statistiques Globales"), 0, 1);

            $pdf->SetFont('Arial', '', 12);
            $pdf->Cell(0, 7, utf8_decode("Réservations (hors annulées) : " . ($global->total_reservations ?? 0)), 0, 1);
            $pdf->Cell(0, 7, utf8_decode("Total Pèlerins : " . ($global->total_pelerins ?? 0)), 0, 1);
            $pdf->Cell(0, 7, utf8_decode("Adultes : " . ($global->total_adultes ?? 0)), 0, 1);
            $pdf->Cell(0, 7, utf8_decode("Enfants : " . ($global->total_enfants ?? 0)), 0, 1);
            $pdf->Cell(0, 7, utf8_decode("Bébés : " . ($global->total_bebes ?? 0)), 0, 1);

            $pdf->Ln(8);
        }

        // ==============================
        //   DÉTAIL DES OMRAS
        // ==============================
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->SetFillColor($beige[0], $beige[1], $beige[2]);
        $pdf->Rect(10, $pdf->GetY(), 190, 9, "F");
        $pdf->Cell(0, 10, utf8_decode("Détails des Omras"), 0, 1);

        foreach ($omras as $omra) {
            $pdf->Ln(3);

            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(0, 8, utf8_decode("• {$omra->title} ({$omra->type})"), 0, 1);

            $pdf->SetFont('Arial', '', 11);

            $start = date('d-m-Y', strtotime($omra->date_start));
            $end   = date('d-m-Y', strtotime($omra->date_end));

            $pdf->Cell(0, 6, utf8_decode("Dates : du $start au $end"), 0, 1);
            $pdf->Cell(0, 6, utf8_decode("Durée : {$omra->duration_days} jours"), 0, 1);

            // Hôtels
            $pdf->Cell(0, 6, utf8_decode("Hôtel Médine : " . ($omra->medina_hotel->name ?? "—")), 0, 1);
            $pdf->Cell(0, 6, utf8_decode("Hôtel Makkah : " . ($omra->makkah_hotel->name ?? "—")), 0, 1);

            $pdf->Ln(2);

            // Stats
            $pdf->SetFont('Arial', 'B', 11);
            $pdf->Cell(0, 7, utf8_decode("Statistiques des Réservations"), 0, 1);

            $pdf->SetFont('Arial', '', 11);
            $pdf->Cell(0, 6, utf8_decode("Total : {$omra->reservations_total}"), 0, 1);
            $pdf->Cell(0, 6, utf8_decode("Payées : {$omra->reservations_payes}"), 0, 1);
            $pdf->Cell(0, 6, utf8_decode("Acompte payé : {$omra->reservations_acompte}"), 0, 1);
            $pdf->Cell(0, 6, utf8_decode("En attente : {$omra->reservations_attente}"), 0, 1);

            $pdf->SetTextColor(200, 0, 0);
            $pdf->Cell(0, 6, utf8_decode("Annulées : {$omra->reservations_annule}"), 0, 1);
            $pdf->SetTextColor(0, 0, 0);

            // Pèlerins
            $pdf->Ln(2);
            $pdf->SetFont('Arial', 'B', 11);
            $pdf->Cell(0, 7, utf8_decode("Pèlerins (hors réservations annulées)"), 0, 1);

            $pdf->SetFont('Arial', '', 11);
            $pdf->Cell(0, 6, utf8_decode("Adultes : {$omra->total_adultes}"), 0, 1);
            $pdf->Cell(0, 6, utf8_decode("Enfants : {$omra->total_enfants}"), 0, 1);
            $pdf->Cell(0, 6, utf8_decode("Bébés : {$omra->total_bebes}"), 0, 1);
            $pdf->Cell(0, 6, utf8_decode("Total : {$omra->total_pelerins}"), 0, 1);

            $pdf->Ln(5);
        }

        // ==============================
        //   SECTION CYBLAGE D’ÂGE
        // ==============================
        $pdf->Ln(5);

        $pdf->SetFillColor($grisClair[0], $grisClair[1], $grisClair[2]);
        $pdf->Rect(10, $pdf->GetY(), 190, 10, "F");

        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 12, utf8_decode("Ciblage par Âge"), 0, 1);

        
        $pdf->SetFont('Arial', '', 12);

        $ageData = $data->age_stats ?? [
            "18_30 ans" => 25,
            "31_45 ans" => 40,
            "46_60 ans" => 22,
            "60 + ans"   => 13,
        ];

        foreach ($ageData as $label => $value) {
            $pdf->Cell(0, 8, utf8_decode("$label : $value%"), 0, 1);
        }

        // ==============================
        //   SAUVEGARDE PDF
        // ==============================
        $folder = public_path("pdf_reports");
        if (!file_exists($folder)) mkdir($folder, 0777, true);

        $filePath = $folder . "/rapport_{$year}_{$month}.pdf";

        $pdf->Output("F", $filePath);

        return $filePath;
    }
}
