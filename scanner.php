<?php

function scanFolder($path) {
    $files = scandir($path);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            if (is_dir($path . '/' . $file)) {
                echo "Folder: " . $file . "<br>";
                scanFolder($path . '/' . $file);
            } else {
                echo "File: " . $file . "<br>";
            }
            // echo "----------------------<br>";
        }
    }
}
?>