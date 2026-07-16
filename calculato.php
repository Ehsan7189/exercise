<?php
$number1 = isset($_GET["number1"]) ? (float) $_GET["number1"] : 0;
$number2 = isset($_GET["number2"]) ? (float) $_GET["number2"] : 0;
$operator = isset($_GET["operator"]) ? (string) $_GET["operator"] : "";


function sumation($n1, $n2)
{
    return $n1 + $n2;
}
;
function mines($n1, $n2)
{
    return $n1 - $n2;

}
;
function division($n1, $n2)
{
    if ($n2 == 0) {
        return "devide by zero not allowed";
    }
    ;
    return $n1 / $n2;

}
;
function multiple($n1, $n2)
{
    return $n1 * $n2;

}
;


switch ($operator) {

    case "+":

        echo sumation($number1, $number2);
        break;

    case "-":
        echo mines($number1, $number2);
        break;

    case "*":
        echo multiple($number1, $number2);
        break;

    case "/":
        echo division($number1, $number2);
        break;
    default:
        echo "no valid oprator";
        break;
}

