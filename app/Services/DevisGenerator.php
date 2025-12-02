<?php

namespace App\Services;

require base_path('vendor/setasign/fpdf/fpdf.php');
use App\Models\Devis;

class DevisGenerator
{
    public static function generer(Devis $devis)
    {

$devis->load(['omra.makkahHotel', 'omra.medinaHotel']);

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetMargins(15, 5, 15);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetFont('Arial', '', 11);




        // 🎨 Couleurs principales
        $grisClair = [240, 240, 240];
        $beige = [250, 248, 240];
        $bordure = [220, 220, 220];

        // ===========================
        // 🧾 EN-TÊTE
        // ===========================



// ===========================
// 🏷️ LOGO EN HAUT
// ===========================
$logoPath = str_replace('\\', '/', public_path('images/noussouki_logo.png'));

// Position/tailles (en mm)
$logoX = 164;
$logoY = 4;
$logoW = 35;     // largeur fixe, hauteur auto
$logoH = 15;     // estime une hauteur "visuelle" pour calculer l'espace (tu peux ajuster)

if (file_exists($logoPath)) {
    // Si tu veux une hauteur exacte, mets-la en 4e param plutôt que la largeur
    // $pdf->Image($logoPath, $logoX, $logoY, 0, $logoH);
    $pdf->Image($logoPath, $logoX, $logoY, $logoW); // largeur fixée
}

// ===========================
// 🧾 EN-TÊTE (bandeau beige)
// ===========================
// Espace sous le logo avant le bandeau
$gapBelowLogo = 4; // ajuste pour descendre/monter tout le bloc
$headerTop    = $logoY + $logoH + $gapBelowLogo; // ex: 8 + 12 + 8 = 28mm
$headerH      = 30; // hauteur du bandeau

$pdf->SetFillColor(250, 248, 240); // beige

// Lignes de texte dans le bandeau, basées sur $headerTop
$pdf->SetXY(15, $headerTop - 3); // remonte de 5 mm
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(100, 2, utf8_decode("MonSite Omra"), 0, 0, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 2, utf8_decode($devis->nom_client . ' ' . $devis->prenom_client), 0, 1, 'R');

$pdf->SetXY(15, $headerTop + 1);
$pdf->SetFont('Arial', '', 10);
   // $pdf->Cell(20,5,'01 79 36 01 66',0,1,'L',1);

$pdf->Cell(100, 5, utf8_decode("01 79 36 01 66"), 0, 0, 'L');
$pdf->Cell(0, 5, utf8_decode($devis->email_client), 0, 1, 'R');

$pdf->SetXY(15, $headerTop + 6);
$pdf->Cell(100, 5, utf8_decode("reservation@noussoukitravel.com"), 0, 0, 'L');
$pdf->Cell(0, 5,   utf8_decode($devis->tel_client), 0, 1, 'R');

 
//$pdf->Rect(0, $headerTop, 190, $headerH, 'F');

$pdf->SetXY(15, $headerTop + 10);
 $pdf->setFillColor(232, 226, 217);

 

$lineY = $pdf->GetY() + 6; // juste sous le bloc précédent
$pdf->SetFillColor(232, 226, 217); // beige
$pdf->Rect(10, $lineY, 190, 8, 'F'); // fine ligne beige


$dt = new \DateTime($devis->created_at, new \DateTimeZone('Europe/Paris'));

// -----------------------------
// INFOS À DROITE DANS LA BANDE
// -----------------------------
$pdf->SetFont('Helvetica','',11);

// Créé le : (gauche)
$pdf->SetXY(15, $lineY + 2);
$pdf->Cell(95, 5, utf8_decode('Créé le : ' . $dt->format('d/m/Y à H:i:s')), 0, 0, 'L');

// Devis Numéro (droite – ligne 1)
$pdf->SetXY(115, $lineY + 2);
$pdf->Cell(85, 5, utf8_decode('Devis Numéro : ' . $devis->numero_devis), 0, 1, 'R');

// Référence (droite – ligne 2, juste en dessous)
$pdf->SetXY(115, $lineY + 7);
$pdf->Cell(85, 5, utf8_decode('Référence : ' . $devis->reference), 0, 1, 'R');





// Laisse un peu d'air après le bandeau avant le contenu
$pdf->SetY($headerTop + $headerH + 2);


      //  $pdf->Ln(2);

        // ===========================
        // 🕌 TITRE FORMULE
        // ===========================

        $pdf->SetFont('Arial', 'B', 13);
        $pdf->Cell(0, 8, utf8_decode($devis->omra_titre), 0, 1, 'L');

$pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 6, utf8_decode("Du {$devis->date_depart} au {$devis->date_retour} | Nombre de jours : {$devis->duree_jours} jours"), 0, 1);
        $pdf->Cell(0, 6, utf8_decode("Départ : {$devis->ville_depart}"), 0, 1);
        $pdf->Cell(0, 6, utf8_decode("Arrivée : Médine"), 0, 1);
        $pdf->Ln(2);

        // ===========================
        // 🏨 HÉBERGEMENTS
        // ===========================


$hotelMedina = $devis->omra->medinaHotel;
$hotelMakkah = $devis->omra->makkahHotel;

// --- Récupération sécurisée des infos
$hotelMedinaNom      = $hotelMedina->name ?? 'Non spécifié';
$hotelMedinaEtoiles  = $hotelMedina->stars ?? '';
$hotelMedinaDistance = $hotelMedina->distance_to_haram ?? 'Distance inconnue du Haram';

$hotelMakkahNom      = $hotelMakkah->name ?? 'Non spécifié';
$hotelMakkahEtoiles  = $hotelMakkah->stars ?? '';
$hotelMakkahDistance = $hotelMakkah->distance_to_haram ?? 'Distance inconnue du Haram';

// --- Exemple d'affichage dans ton PDF
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 6, utf8_decode("- 5 nuits à Médine à l hotel: {$hotelMedinaNom}  {$hotelMedinaEtoiles} *situé à {$hotelMedinaDistance} Du Haram "), 0, 1, 'L');
$pdf->Cell(0, 6, utf8_decode("- 5 nuits à Makkah à l hotel:  {$hotelMakkahNom}  {$hotelMakkahEtoiles}*  situé à  {$hotelMakkahDistance} Du Haram "), 0, 1, 'L');


/*
        $pdf->SetFont('Arial', '', 12);
        $pdf->MultiCell(0, 8, utf8_decode(
            "- {$devis->nuit_medina} nuits à Médine : {$devis->hotel_medina}\n" .
            "- {$devis->nuit_makkah} nuits à Makkah : {$devis->hotel_makkah}"
            
           
        ));
        */
 
       $pdf->Cell(0, 6, utf8_decode("Pension : {$devis->pension}"), 0, 1);
   $pdf->Ln(3);
 $pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 8, utf8_decode("INCLUS DANS LA FORMULE :"), 0, 1, 'L');
$pdf->SetFont('Arial', '', 11);
$items = [
    "Les hôtels tels que mentionnés ou équivalents.",
    "L/accompagnement technique et religieux par un guide de l’équipe .",
    "Les repas inclus tels que mentionnés dans la formule. ",  
    "Les formalités de délivrance des visas.",
    "Les vols aller-retour, avec ou sans escales.",
    "Les cours religieux dispensés à Médine.",
    "Les transferts internes entre les différentes villes d Arabie Saoudite."
];

$pdf->Ln(3);

// Boucle sur les éléments
foreach ($items as $item) {
    $pdf->MultiCell(0, 5, utf8_decode("- $item"), 0, 'L');
}

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 8, utf8_decode("Non INCLUS DANS LA FORMULE :"), 0, 1, 'L');
$pdf->SetFont('Arial', '', 11);
$items = [
    "L 'assurance multirisque.",
    " Les repas non-mentionnés.",
    "Vaccin contre la méningite ACYW135.",
    "Les dépenses d ordre personnel"

];



// Boucle sur les éléments
foreach ($items as $item) {
    $pdf->MultiCell(0, 5, utf8_decode("- $item"), 0, 'L');
}
  
        $pdf->Ln(3);

        // ===========================
        // 💰 TABLEAU TARIFS
        // ===========================
        $pdf->SetFillColor(232, 226, 217);
        $pdf->SetDrawColor($bordure[0], $bordure[1], $bordure[2]);

        $pdf->Cell(80, 8, utf8_decode('Description'), 1, 0, 'C', true);
        $pdf->Cell(35, 8, utf8_decode('Prix unitaire'), 1, 0, 'C', true);
        $pdf->Cell(35, 8, utf8_decode('Quantité'), 1, 0, 'C', true);
        $pdf->Cell(35, 8, utf8_decode('Prix TTC'), 1, 1, 'C', true);

        $pdf->SetFont('Arial', '', 12);

        $pdf->Cell(80, 8, utf8_decode("Adulte chambre {$devis->type_chambre}"), 1);
        $pdf->Cell(35, 8, "{$devis->prix_unitaire_adulte} EUR ", 1, 0, 'C');
        $pdf->Cell(35, 8, "{$devis->adultes}", 1, 0, 'C');
        $pdf->Cell(35, 8, number_format($devis->prix_unitaire_adulte * $devis->adultes, 0, ',', ' ') . " EUR", 1, 1, 'C');

        $pdf->Cell(80, 8, utf8_decode("Enfant chambre {$devis->type_chambre}"), 1);
        $pdf->Cell(35, 8, "{$devis->prix_unitaire_enfant} EUR", 1, 0, 'C');
        $pdf->Cell(35, 8, "{$devis->enfants}", 1, 0, 'C');
        $pdf->Cell(35, 8, number_format($devis->prix_unitaire_enfant * $devis->enfants, 0, ',', ' ') . " EUR", 1, 1, 'C');

        $pdf->Cell(80, 8, utf8_decode("Bébé chambre {$devis->type_chambre}"), 1);
        $pdf->Cell(35, 8, "{$devis->prix_unitaire_bebe} EUR", 1, 0, 'C');
        $pdf->Cell(35, 8, "{$devis->bebes}", 1, 0, 'C');
        $pdf->Cell(35, 8, number_format($devis->prix_unitaire_bebe * $devis->bebes, 0, ',', ' ') . " EUR", 1, 1, 'C');

  $pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(232, 226, 217);
$pdf->Cell(150, 8, utf8_decode("TOTAL TTC"), 1, 0, 'L', true);
$pdf->Cell(35, 8, number_format($devis->montant_total, 0, ',', ' ') . " EUR", 1, 1, 'C', true);
// ✅ Vérifie paiement accompli
$acomptePaye = false;
$montantAcompte = 0;

// si le modèle contient une valeur d’acompte
if (!empty($devis->reservation) && !empty($devis->reservation->acompte_amount)) {
    $acomptePaye = true;
    $montantAcompte = $devis->reservation->acompte_amount;
}
// ou si le statut indique paiement
elseif (isset($devis->statut) && in_array($devis->statut, ['acompte_paye', 'paye'])) {
    $acomptePaye = true;
    $montantAcompte = 200; // valeur par défaut
}

$pdf->Ln(2);

if ($devis->statut === 'acompte_paye') {
    $montantAcompte = $devis->reservation->acompte_amount ?? 200;

    $pdf->SetFont('Arial','B',11);
    $pdf->SetTextColor(0,128,0);
    $pdf->Cell(0,6,utf8_decode("Acompte payé : {$montantAcompte} EUR"),0,1,'L');

    $reste = $devis->montant_total - $montantAcompte;
    $pdf->SetTextColor(0,0,0);
    $pdf->Cell(0,6,utf8_decode("Solde restant à payer : {$reste} EUR"),0,1,'L');
}

if ($devis->statut === 'paye') {
    $pdf->SetFont('Arial','B',11);
    $pdf->SetTextColor(0,128,0);
    $pdf->Cell(0,6,utf8_decode("Payé : 100%"),0,1,'L');

    $pdf->SetTextColor(0,0,0);
    $pdf->Cell(0,6,utf8_decode("Solde restant à payer : 0 EUR"),0,1,'L');
}

if ($devis->statut === 'expire') {
    $pdf->SetFont('Arial','B',12);
    $pdf->SetTextColor(200,0,0);
    $pdf->Cell(0,8,utf8_decode("⚠️ Devis expiré"),0,1,'L');
    $pdf->SetTextColor(0,0,0);
}


if ($devis->statut === 'annule') {
    $pdf->SetFont('Arial','B',12);
    $pdf->SetTextColor(200,0,0);
    $pdf->Cell(0,8,utf8_decode("⚠️ Devis Annulé"),0,1,'L');
    $pdf->SetTextColor(0,0,0);
}



// 🧾 Mentions légales compactées
$pdf->Ln(1);
$pdf->SetFont('Arial', 'I', 8);
$pdf->MultiCell(0, 4, utf8_decode(
    "Devis valable 24h — Prévoir un supplément de 20 EUR pour tout renvoi de document."
));

// 📍 Lieu et date
$pdf->Ln(1);
$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(0, 5, utf8_decode('Fait à Garges-Lès-Gonesse le ' . date("d/m/Y")), 0, 1, 'R');

// ✍️ Signature
$y = $pdf->GetY();
$pdf->SetY($y + 1);

$imagePath = public_path('images/signe.jpg');
if (file_exists($imagePath)) {
    $pdf->Image($imagePath, 130, $pdf->GetY(), 70, 40); // largeur réduite
}

$pdf->Ln(36);
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetTextColor(40, 40, 40);
$pdf->Cell(0, -6, utf8_decode("Agence NOUSSOUKI TRAVEL by CLICK AND TRAVEL"), 0, 1, 'C');
$pdf->SetTextColor(0, 0, 0);

// ===========================
// 💾 ENREGISTREMENT FINAL
// ===========================
$fileName = 'devis_' . $devis->numero_devis . '.pdf';
$folderPath = public_path('pdf_devis');
$filePath = $folderPath . '/' . $fileName;

if (!file_exists($folderPath)) mkdir($folderPath, 0777, true);
$pdf->Output('F', $filePath);

$relativePath = 'pdf_devis/' . $fileName;
$devis->update(['pdf_path' => $relativePath]);
return $relativePath;
    }}