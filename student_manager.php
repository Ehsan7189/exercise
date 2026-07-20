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

function searchStu($list, $filed, $value)
{

    $foundStudent = null;

    foreach ($list as $student) {
        if ($student[$filed] === $value) {
            $foundStudent = $student;
            break;
        }


    }

    if ($foundStudent !== null) {
        return $foundStudent;
    } else {
        ;
        return "studetn not found";
    }
}

function opration($command, &$students, &$name, &$grades, $filed = '')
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

            $students[] = addStudent($name, $grades);

            break;

        case '3':
            echo "add student";
            echo "==================";

            $students[] = addStudent($name, $grades);

            break;

        case '4':
            echo "serch";

            searchStu();

            break;

        default:
            # code...
            break;
    }
}


// $students[] = ["name" => $name, "grades" => $grades];
// print_r($students);