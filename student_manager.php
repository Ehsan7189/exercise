<?php

$student = [
    ["name" => "saman", "grades" => [18, 13, 18, 14, 19]],
    ["name" => "milad", "grades" => [18, 19, 18.9, 17, 19]]
];

function showList()
{

}

function opration($command)
{

    switch ($command) {
        case '1':
            echo "lists of students";

            showList()

            break;

        default:
            # code...
            break;
    }
}