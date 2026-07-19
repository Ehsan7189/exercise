<?php

$students = [
    ["name" => "saman", "grades" => [18, 13, 18, 14, 19]],
    ["name" => "milad", "grades" => [18, 19, 18.9, 17, 19]]
];


$opr = $_GET["opr"] ?? -1;
$name = $_GET["name"] ?? "";
$grades = $_GET["grades"] ?? [];

function showList($studeList)
{

    foreach ($studeList as $student) {
        $result = "name:" . $student["name"] . "<br><br>";
        $result .= "grade:";
        foreach ($student["grades"] as $garade) {
            $result .= $garade . " ";
        }
        $result .= '<br><br>------------------------';
        return $result;

    }
}

function addStudent($name, $garde)
{
    return ["name" => $name, "grades" => $garde];
}

function opration($command, &$students, &$name, &$grades)
{

    switch ($command) {
        case '1':
            echo "lists of students";
            echo "==================";

            showList($students);

            break;
        case '2':
            echo "add student";
            echo "==================";

            addStudent($name, $grades);


            showList();

            break;

        default:
            # code...
            break;
    }
}


// $students[] = ["name" => $name, "grades" => $grades];
// print_r($students);