<?php

function incrementFile($filename) : int {
    if(file_exists($filename)){
        $fp = fopen($filename, "r+") or die("Failed to open the file");
        flock($fp, LOCK_EX);
        $count = fread($fp, filesize($filename)) +1;
        ftruncate($fp, 0); 
        fseek($fp, 0);
        fwrite($fp, $count);
        flock($fp, LOCK_UN);
        fclose($fp);
    }
    else {
        $count = 1;
        file_put_contents($filename, $count);
    }
    return $count;
}

echo incrementFile("views.txt");

/*
Figure out how to add the image created as the echo
https://www.youtube.com/watch?v=oDQCyQahn68
*/

?>