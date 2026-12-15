<?php
$q = $_GET["q"]; //from ?q=
$names = ["Goodness", "Levi", "Maddie"];
$found = "";
foreach ($names as $name) {
    if(str_contains(strtolower($name), strtolower($q))) {
        $found = $found . "<p>" . $name . "<p>";
    }
}
if ($found ==="") {
    echo "there are no results found" . $q;
} else {
    echo $found;
}
?>
