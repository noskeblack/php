<?php

for ($i = 1; $i <= 5; $i++) {
    echo $i * 2 . "<br />";
}

$i = 0;

while ($i < 3) {
    echo 'i=' . $i . "<br />";
    $i += 1;
}

$count = 0;

while ($count <= 20) {
    ++$count; # code...
    echo $count . "<br />";
}

$i = 0;

while ($i < 10) {
    if ($i == 5) {
        break;
    }
    echo $i;
    $i++;
}

echo "<br />";
$i = 0;

while ($i < 10) {
    if ($i == 5) {
        $i++;
        continue;
    }
    echo $i;
    $i++;
}

$a = 0;
while ($a <= 100) {
    if ($a === 20) {
        break;
    }
    if ($a % 3 === 0) {
        $a++;
        continue;
    }
    echo $a . "<br />";
    $a++;
}
$i = 0;
do {
    echo $i .  "<br />";
    $i++;
} while ($i < 5);

$num = 0;

do {
    echo "num=" . $num . "<br />";
    $num++;
} while ($num < 3);


$fizz = 1;
for ($fizz = 1; $fizz <= 50; $fizz++) {
    if ($fizz % 15 === 0) {
        echo "FizzBuzz" . "<br />";
    } elseif ($fizz % 5 === 0) {
        echo "Buzz" . "<br />";
    } elseif ($fizz % 3 === 0) {
        echo "Fizz" . "<br />";
    } else {
        echo $fizz . "<br />";
    }
}



$a = 1;
$b = 1;
while ($a <= 5) {
    if ($b <= 5) {
        echo "●";
        $b++;
    } else {
        echo "<br />";
        $a++;
        $b = 1;
    }
}

for ($i = 1; $i < 6; $i++) {
    for ($j = 1; $j < 6; $j++) {
        echo "●";
    }
    echo "<br />";
}
