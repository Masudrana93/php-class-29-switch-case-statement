<h1> Switch Case Statement  </h1>


<!-- /*=====================================
         Switch Case Statement
========================================*/ -->

<?php

// switch case: ata 'if else - else if' condition er motoi kaj kore. 
//if else condition a jokhon aki variable a onek golo data/value store kori, tokhon agolo chain er moto codition 'if else and else if'  use kore output a dekhai. 'switch case' o same kaj tai kore thake. but er syntex/structure ta alada.


// example: 'if else - else if' 

$name= "Rana";

if ( $name == "Masud" ) {
   echo "Hello $name";

} else if ( $name == "Rana" ) {
   echo "Hello $name";
   
} else{
   echo "Bye";
}


echo "<br>"; //for break


//Example: switch case

$name = "Islam";

switch ($name) {
   
   case "Majed":  //condition, if er moto ($name == "Masud")
      echo "Hello $name";

      break; // protita 'case and echo' er por 'break' use korte hobe, tanahole  je conditiontar shate variable er value match korbe er portheke r kono 'case' er condition check korbena, just porer shob 'echo' er data golo ouput a print korbe.

   case "Islam":
      echo "Hello $name";

      break;

   default:   //else er moto kaj kore
      echo "Bye";

}

echo "<br>"; //for break


// Example: case a 'OR' ( || )  er use . if er moto 'switch case' o 'OR' use kora jai ( case "Majed : case Islam";)


$name = "Islam";

switch ($name) {
   
   case "Majed":
   case "Islam":   //  Ata 'OR' er structure
      echo "Hello PHP $name";

   break; 

   case "Mehrab":
      echo "Hello $name";

   break; 

   default:   
      echo "Bye";

}



echo "<br>"; //for break


// if a - OR 
$name= "Ranar";

if ( $name == "Masud" || $name == "Ranar" ) {
   echo "Hello $name";

} else if ( $name == "Ranar" ) {
   echo "Hello $name";
   
} else{
   echo "Bye";
}


echo "<br>"; //for break
echo "<br>"; //for break


//another example of switch case

$num = 4;

switch ( $num ) {

   case 1:  // akhane conditionta dewa hoyeche. if er moto
      echo "One";
      break;
   case 2:
      echo "Two";
      break;
   case 3:
      echo "Three";
      break;
   case 4:
      echo "Four";
      break;

   default:
      echo "bye";


}


?>
 




