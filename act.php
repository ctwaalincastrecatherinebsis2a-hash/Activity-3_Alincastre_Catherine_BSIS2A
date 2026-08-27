<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php
// Activity #3: Grade Evaluator 

$alincastre_studentinfo = ["name" => "Catherine Alincastre", "age" => 19, "cys" => "BSIS 1-A"];
$alincastre_grades = ["CC-IC 123" => 90, "CT-WD 123" => 74, "CC-CP2 123" => 86, "IS-FIS 123" => 93, "CT-OOP 123" => 75];
    
    
    echo "==============================\n";
    echo "--------STUDENT REPORT--------";
    echo "\n==============================";
    echo "\nName: ";
    echo $alincastre_studentinfo['name'];
    echo "\nAge: ";
    echo $alincastre_studentinfo['age'];
    echo "\nCYS: ";
    echo $alincastre_studentinfo['cys'];
    echo "\n\nFinal Grades: ";
    echo "\nCC-IC 123: ";
    echo $alincastre_grades['CC-IC 123'];
    echo "\nCT-WD 123: ";
    echo $alincastre_grades['CT-WD 123'];
    echo "\nCC-CP2 123: ";
    echo $alincastre_grades['CC-CP2 123'];
    echo "\nIS-FIS 123: ";
    echo $alincastre_grades['IS-FIS 123'];
    echo "\nCT-OOP 123: ";
    echo $alincastre_grades['CT-OOP 123'];
   
//Add and divide 5 subjects
$alincastre_sum = array_sum($alincastre_grades);   
$alincastre_totalItems = count($alincastre_grades); 

//Calculate the average 
$alincastre_average = $alincastre_sum / $alincastre_totalItems;

//Evaluate the average 
if ($alincastre_average >= 74.5) {
    $alincastre_remarks = "Passed";
} else {
    $alincastre_remarks = "Failed";
}

//Evaluation of Corrresponding Letter Grade
if ($alincastre_average >= 90 && $alincastre_average <= 100) {
    $alincastre_letterGrade = "A";
} elseif ($alincastre_average >= 80 && $alincastre_average <= 89) {
    $alincastre_letterGrade = "B";
} elseif ($alincastre_average >= 70 && $alincastre_average <= 79) {
    $alincastre_letterGrade = "C";
} elseif ($alincastre_average >= 60 && $alincastre_average <= 69) {
    $alincastre_letterGrade = "D";
} elseif ($alincastre_average >= 0 && $alincastre_average <= 59) {
    $alincastre_letterGrade = "F";
} else {
    $alincastre_letterGrade = "Invalid Grade";
}

//Output
echo "\n\nAverage Grade: " .$alincastre_average;
echo "\n\nRemarks: " .$alincastre_remarks ;
echo "\n\nCorrresponding Letter Grade: " .$alincastre_letterGrade;
?>

</body>
</html>


