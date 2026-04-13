<?php 
$filename = "variable.php"; 
$mode = "r"; 

// Check if the file exists before trying to open it
if (file_exists($filename)) {
    $handle = fopen($filename, $mode); 
    
    if ($handle === false) { 
        echo "Error: Could not open the file. Check your permissions."; 
    } else { 
        echo "File opened successfully!";
        // Perform actions here...
        
        fclose($handle);
    } 
} else {
    echo "Error: The file '$filename' does not exist in this directory.";
}
?>