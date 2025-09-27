<?php
include 'db_connect.php';
function translateToMarathi($text) {
    $dictionary = [
        "paiinjan" => "पैंजण",
        "ring" => "अंगठी",
        "chain" => "चेन",
        "jodvi" => "जोडवी",
        "bangle" => "बांगडी",
        "mini mangalsutra" => "मिनी मंगलसूत्र",
        "rani haar" => "राणीहार",
        "galsari" => "गळसरी",
        "kolhapuri saaj" => "कोल्हापूर साज",
        "nath" => "नथ",
        "tode" => "तोडे",
        "karnfule" => "कर्णफुले",
        "tops" => "टॉप्स",
        "moti bangdi" => "मोती बांगडी",
        "zube" => "झुबे",
        "chandi" =>"चांदी"                                                              
    ];

    $key = strtolower(trim($text));
    return $dictionary[$key] ?? $text;
}

  //$translatedName = translateToMarathi($row["name"]);
?>