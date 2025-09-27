<?php
session_start(); // Ensure session is started

// Default language (fallback)
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en';

// Translation array
$translations = [
    "en" => [
        "home" => "Home",
        "mangalsutra" => "Mangalsutra",
        "ring" => "Ring",
        "necklace" => "Necklace",
        "ranihar" => "Ranihar",
        "kolhapuri_saj" => "Kolhapuri Saj",
        "nath" => "Nath",
        "others" => "Others"
    ],
    "mr" => [
        "home" => "मुख्यपृष्ठ",
        "mangalsutra" => "मंगळसूत्र",
        "ring" => "अंगठी",
        "necklace" => "गळसरी",
        "ranihar" => "राणीहार",
        "kolhapuri_saj" => "कोल्हापुरी साज",
        "nath" => "नथ",
        "others" => "इतर"
    ],
    "hi" => [
        "home" => "मुख्य पृष्ठ",
        "mangalsutra" => "मंगलसूत्र",
        "ring" => "अंगूठी",
        "necklace" => "हार",
        "ranihar" => "राणीहार",
        "kolhapuri_saj" => "कोल्हापुरी साज",
        "nath" => "नथ",
        "others" => "अन्य"
    ]
];

// Get translations for the selected language
$lang_text = $translations[$lang];
?>
