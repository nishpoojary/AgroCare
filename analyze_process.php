<?php
include "config.php";

if (isset($_POST['analyze'])) {
    $crop = $_POST['crop_type'];
    $soil = $_POST['soil_type'];
    
    // User data from form
    $n_u = floatval($_POST['n_val'] ?? 0);
    $p_u = floatval($_POST['p_val'] ?? 0);
    $k_u = floatval($_POST['k_val'] ?? 0);
    $ph_u = floatval($_POST['ph_val'] ?? 7.0);

    $best_fert = "NPK Balanced";
    $min_diff = 999999;
    $extra = [];

    // Open your dataset
    if (($handle = fopen("fertilizer_recommendation.csv", "r")) !== FALSE) {
        fgetcsv($handle); // Skip header
        while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // Column Mapping: 0=Soil, 1=pH, 5=N, 6=P, 7=K, 11=Crop, 19=Fertilizer
            if (trim($row[11]) == $crop && trim($row[0]) == $soil) {
                // Calculation: Sum of absolute differences
                $diff = abs($n_u - $row[5]) + abs($p_u - $row[6]) + abs($k_u - $row[7]) + abs($ph_u - $row[1]);
                
                if ($diff < $min_diff) {
                    $min_diff = $diff;
                    $best_fert = $row[19];
                    $extra = ['temp' => $row[8], 'moist' => $row[2], 'rain' => $row[10]];
                }
            }
        }
        fclose($handle);
    }

    $res_url = "analysis_result.php?" . http_build_query([
        'fert' => $best_fert, 'crop' => $crop, 'temp' => $extra['temp'] ?? 0, 'moist' => $extra['moist'] ?? 0, 'rain' => $extra['rain'] ?? 0
    ]);
    header("Location: $res_url");
    exit();
}