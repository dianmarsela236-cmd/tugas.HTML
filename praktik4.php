<?php

// Bilangan Ganjil 1–20
echo "Bilangan Ganjil 1–20:\n";
for ($i = 1; $i <= 20; $i++) {
    if ($i % 2 != 0) {
        echo $i . " ";
    }
}

echo "\n\n";

// Bilangan Genap 1–20
echo "Bilangan Genap 1–20:\n";
for ($i = 1; $i <= 20; $i++) {
    if ($i % 2 == 0) {
        echo $i . " ";
    }
}