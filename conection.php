<!DOCTYPE html>
<head>


</head>
<body>
<?php

$pripojeni = new mysqli(
    "localhost",
    "root",
    "",
    "greatest_database"
);
$vysledek = $pripojeni->query("
SELECT * FROM people
");

while($radek = $vysledek->fetch_assoc()) {
    echo $radek["id"];
    echo $radek["first_name"];
    echo $radek["last_name"];
    echo $radek["height"];
    echo "<br>";
}
?>
</body>
</html>






