<?php

(array) $grades = [10, 9, 18, 20];

// $n = $_GET['n'] ?? null;
function gradesValidator($listOfGrades)
{
    if (empty($listOfGrades)) {
        return 'ther is no grade';
    } else {
        return $listOfGrades;
    }
}
// echo gradesValidator($grades);

function gradesLimits($number)
{
    if (!is_numeric($number)) {
        return "invalid input";
    } elseif ($number < 0 || $number > 20) {
        return "tis number are out of range";
    } else {
        return (int) $number;
    }
}

function sumation($scores)
{
    $total = 0;
    foreach ($scores as $score) {
        if (is_int($score)) {
            $total += $score;
        } else {
            return "invalid input";
            break;
        }
    }
    return $total;
}

function average($scores, $sumation)
{
    $count = count($scores);

    return $sumation / $count;

}


function passStatus($avg)
{

    if ($avg < 12) {
        return 'you are not pass';
    } elseif ($avg <= 12 || $avg < 17) {
        return 'you are pass';
    } else {
        return 'you are elite';
    }


}

function result($avg, $state)
{
    $state = passStatus($avg);
    return "$state <br> result $state";
}
