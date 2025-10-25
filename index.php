<?php
$firstName = "John";
$age = 25;
echo 'My first name is ' . $firstName . ' and I am ' . $age . ' years old.';
echo '<br>';

$arrayOne = [1, 2, 3, 4, 5, 'Jay', 'John', 'Doe', 'Jane', 'Smith'];
$arrayOne[3] = 10; // This line is not necessary, but included to match the context
print_r($arrayOne);
echo '<br>';

$arrayTwo = ['mango', 'banana', 'apple', 'orange'];
echo count($arrayTwo) . '<br>';
for ($i = 0; $i < count($arrayTwo); $i++) {
    echo $arrayTwo[$i] . '<br>';
}
// print_r($arrayTwo[2]);

$arrayThere = [
    'age' => 25,
    'name' => 'John',
    'address' => 'Ogbomoso'
];

print_r($arrayThere['name']);
echo '<br>';


?>

