<?php
$f = 'C:\laragon\www\webgis\webgisspbu-parsiltanah\index.php';
$c = file_get_contents($f);
$c = str_replace('\${', '${', $c);
file_put_contents($f, $c);
echo "Done";
