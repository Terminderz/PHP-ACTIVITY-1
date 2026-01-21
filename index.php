<?php   
    // variables
    $Name = "Jan Michael M. Domingo";
    $Age = 18;
    $School_ID = "24-SHS-QC100174";
    $Adress = "1 Narra, Brgy Amihan Proj 3, Quezon City";
    $School_Adress = "960 Aurora Blvd., Quezon City, Philippines 1109.";
    $Hobbies = "Baskebtall, Music and Games";
    $Course = "ICT";
    $Section = "12 - ICT1";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hello, I'm  <?php print($Name) ?>, 
    <br>
    and I am <?php print($Age) ?>, 
    <br>
    My school ID is <?php print($School_ID) ?>, 
    <br>
    I live in <?php print($Adress) ?>, I studied in <?php print($School_Adress) ?>,
    <br>
    My hobbies are <?php print($Hobbies) ?>, My course is <?php print($Course) ?>, 
    <br>
    My section is <?php print($Section) ?> </h1>
</html>