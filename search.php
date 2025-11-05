<?php
// Keyword-to-anchor map for services and therapists
$searchMap = [
  // Services
  "ayurvedic therapy" => "#ayurveda",
  "ayurveda" => "#ayurveda",
  "yoga" => "#yoga",
  "meditation" => "#yoga",
  "nutrition" => "#nutrition",
  "nutrition consultation" => "#nutrition",
  "physical therapy" => "#physical-therapy",
  "physiotherapy" => "#physical-therapy",
  "massage" => "#massage",
  "massage therapy" => "#massage",
  "aromatherapy" => "#aromatherapy",
  "acupuncture" => "#acupuncture",
  "counseling" => "#nutrition",

  // Therapists
  "nivetha fernando" => "#therapist-a",
  "kevin raj" => "#therapist-b",
  "tharushi perera" => "#therapist-c",
  "ruwan pathirana" => "#therapist-d",
  "meera khan" => "#therapist-e",
  "roshan silva" => "#therapist-f"
];

// Get the query, sanitize it
$query = isset($_GET['query']) ? strtolower(trim($_GET['query'])) : '';

// Default redirect URL
$redirectUrl = 'servicespage.html';

// Try to find a matching keyword
foreach ($searchMap as $keyword => $anchor) {
  if (strpos($query, $keyword) !== false) {
    $redirectUrl .= $anchor;
    break;
  }
}

// Redirect user to the determined section
header("Location: $redirectUrl");
exit;
?>
