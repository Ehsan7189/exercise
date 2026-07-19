<?php

$students = [
    ["name" => "saman", "grades" => [18, 13, 18, 14, 19]],
    ["name" => "milad", "grades" => [18, 19, 18.9, 17, 19]]
];

function showList($studeList)
{

    foreach ($studeList as $student) {
        $result = "name:" . $student["name"] . "<br><br>";
        $result .= "grade:";
        foreach ($student["grades"] as $garade) {
            $result .= $garade . " ";
        }
        $result .= '<br><br>-----------------------';
        return $result;

    }
}



// function opration($command)
// {

//     switch ($command) {
//         case '1':
//             echo "lists of students";
//             echo "=" * 18;

//             showList();

//             break;

//         default:
//             # code...
//             break;
//     }
// }