<?php

// $kalitlar = "kalitlar";
// echo $kalitlar;

// $son1 = 13;
// $son2 = 15;
// echo $son1 + $son2;
// $son = 14;
// if ($son %2== 0) {
//     echo "juft son";
// }else{
//     echo "toq son";
// }


// $son = 0;
// for ($son = 15; $son < 26; $son++) {
//     echo $son . "</br>";
    
// }




// // "car" degan o'zgaruvchi ochamiz va uni for sikli bilan chiqaramiz
// $car = "Nexia";
// for ($i = 0; $i < 5; $i++) {
// 	echo $car . "<br>";
// 


// $son1 = 13;
// $son2 = 15;

// $amalar = "+";
// switch ($amalar){
// 	case "+":
// 		echo "Qo'shish: " . $son1 + $son2;
// 		break;
// 	case "-":
// 		echo "Ayirish: " . $son1 - $son2;
// 		break;
// }







// $array = [10, 20, 30, 40, 50]; 





// $massiv = array(13, 15, 17, 19, 21, 23, 25, 22, 29, 31);
// for ($i = 0; $i < 10; $i++) {
// 	if ($massiv[$i] % 2 == 0) {
// 		echo $massiv[$i] . " juft son<br>";
// 	} else {
// 		echo $massiv[$i] . " toq son<br>";
// 	}
// }
// $sum = array_sum($massiv); 

// echo "Massiv ichidagi sonlarning yig'indisi: $sum";


// $numbers = [13, 15, 17, 66, 44, 23, 22, 22, 29, 88];


// $oddNumbers = [];
// $sum = 0;

// foreach ($numbers as $number) {
//     if ($number % 2 != 0) {
//         $oddNumbers[] = $number;
//         $sum += $number;
//     }
// }


// echo "Toq sonlar: " . implode(", ", $oddNumbers) . "\n";
// echo "Toq sonlar yig'indisi: " . $sum . "\n";


// // Avtomobilni qidirish funksiyasi
// $cars = ["Nexia", "Cobalt", "Malibu", "Spark", "Damas", "Lacetti"];

// // Qidirilayotgan avtomobil nomini o'zgaruvchiga yozish
// $searchCar = "Nexia";

// // Qidirish
// if (in_array($searchCar, $cars)) {
//     echo "$searchCar avtomobili ro'yxatda mavjud.";
// } else {
//     echo "$searchCar avtomobili ro'yxatda mavjud emas.";
// }



// for ($i = 0; $i<=9; $i++) {
//     echo $i ." =". $i . "</br>" ;

// }
// echo "<br>";



// function raqamlaryigindisi($n) {
//     $origin = $n; 
//     $sum = 0;
//     while ($n > 0) {
//         $sum = $n * 10 + $n % 10;
//         $n = (int)($n / 10);
//     }
//     if ($origin == $sum) {
//         echo " polindrom son: $origin ";
//     } else {
//         echo " polindrom son emas: $origin ";
//     }
// }
// raqamlaryigindisi(99);

// Mukammal sonlarni topish funksiyasi
// function findPerfectNumbers($start, $end) {
//     $perfectNumbers = [];

//     for ($i = $start; $i <= $end; $i++) {
//         $sum = 0;

//         // Bo'luvchilarni topish va yig'indisini hisoblash
//         for ($j = 1; $j < $i; $j++) {
//             if ($i % $j == 0) {
//                 $sum += $j;
//             }
//         }

//         // Mukammal sonni tekshirish
//         if ($sum == $i) {
//             $perfectNumbers[] = $i;
//         }
//     }

//     return $perfectNumbers;
// }

// // Oraliqni belgilash
// $start = 1;
// $end = 1000;

// // Mukammal sonlarni topish
// $perfectNumbers = findPerfectNumbers($start, $end);

// // Natijani chiqarish
// echo "Mukammal sonlar ($start dan $end gacha): " . implode(", ", $perfectNumbers) . "\n";


// function findPrimeNumbers($start, $end) {
//     $primeNumbers = [];

//     for ($i = $start; $i <= $end; $i++) {
//         if (isPrime($i)) {
//             $primeNumbers[] = $i;
//         }
//     }

//     return $primeNumbers;
// }

// function isPrime($number) {
//     if ($number < 2) {
//         return false;
//     }

//     for ($i = 2; $i <= sqrt($number); $i++) {
//         if ($number % $i == 0) {
//             return false;
//         }
//     }

//     return true;
// }


// $start = 1;
// $end = 7;



// $primeNumbers = findPrimeNumbers($start, $end);


// echo "Tup sonlar ($start dan $end gacha): " . implode(", ", $primeNumbers) . "\n";





// $son = 29;
// if (isPrime($son)) {
//     echo "$son - tup son";
// } else {
//     echo "$son - tup son emas";
// }






// function mukammalSon($n){
//     $yigindi = 1;
//     for($i = 2;$i <= ($n/2);$i++){
//         $yigindi += $i;
//     }
//     if($yigindi === $n){
//         echo "<br>Mukammal Son" . $n;
//     } else{
//         echo "<br>Mukammal Son Emas" . $n;
//     }
// }

// mukammalSon(2);

// $son1 = 10;
// $son2 = 20;
// $sum = $son1 + $son2;
// echo $sum . "</br>";



// $a = 10;
// $b = 10;

// function compareIntegers($a, $b) {
//     if ($a < $b) {
//         return "$a < $b";
//     } elseif ($a > $b) {
//         return "$a > $b";
//     } else {
//         return "$a = $b";
//     }
// }


// echo compareIntegers($a, $b);




// function calculateRecovered($N, $K) {
//     $infected = 1;
//     $recovered = 0; 
//     for ($day = 1; $day <= $N; $day++) {
//         $newInfected = $infected * $K;
//         $recovered += $infected; 
//         $infected = $newInfected;
//     }

//     return $recovered;
// }


// $N = 5; 
// $K = 2; 


// $recovered = calculateRecovered($N, $K);


// echo "Davolangan insonlar soni: $recovered\n" . "</br>";




// function numberToUzbek($number) {
//     $units = ["", "bir", "ikki", "uch", "to’rt", "besh", "olti", "yetti", "sakkiz", "to’qqiz"];
//     $tens = ["", "o’n", "yigirma", "o’ttiz", "qirq", "ellik", "oltmish", "yetmish", "sakson", "to’qson"];
//     $scales = ["", "ming", "million", "milliard"];

//     if ($number == 0) {
//         return "nol";
//     }

//     $result = "";
//     $scaleIndex = 0;

//     while ($number > 0) {
//         $chunk = $number % 1000;
//         $number = (int)($number / 1000);

//         if ($chunk > 0) {
//             $chunkText = "";

//             $hundreds = (int)($chunk / 100);
//             if ($hundreds > 0) {
//                 $chunkText .= $units[$hundreds] . " yuz ";
//             }

//             $remainder = $chunk % 100;
//             $tensValue = (int)($remainder / 10);
//             $unitsValue = $remainder % 10;

//             if ($tensValue > 0) {
//                 $chunkText .= $tens[$tensValue] . " ";
//             }

//             if ($unitsValue > 0) {
//                 $chunkText .= $units[$unitsValue] . " ";
//             }

//             $chunkText .= $scales[$scaleIndex] . " ";
//             $result = $chunkText . $result;
//         }

//         $scaleIndex++;
//     }

//     return trim($result);
// }


// $number = 1234567;


// echo "$number ning o'zbekcha yozuvi: " . numberToUzbek($number) . "\n" . "</br>"; ;


// 100 marta "salom" deb chiqarish
// for ($i = 1; $i <= 100; $i++) {
//     echo "Salom\n";
// }



















