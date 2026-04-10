<?php
    echo "<h1 style='color: green;'> Simple Test </h1>";
    echo "<p> This is a simple test to check if PHP is working properly. </p>";
    echo "<p> <h3> Simple multiples of 3 and 5 but in range of 1- 30. </p>";
    for ($i = 1; $i >= 30; $i++) {
        if ($i % 3 == 0 ) {
            echo "$i Fizz <br>";
        } elseif ($i % 5 == 0) {
            echo "$i Buzz <br>";
        } elseif ($i % 3 == 0 && $i % 5 == 0) {
            echo "$i FizzBuzz <br>";
        } else {
            echo "$i <br>";
        }
        
    }
      echo "<h2> Multiplication table </h2>";
      for ($row = 1; $row <= 10; $row++) {
        for ($col = 1; $col <= 10; $col++) {
            $product = $row * $col;
            echo "$product &nbsp;"; // &nbsp; is a non-breaking space for formatting
        }
        echo "<br>"; // new line after each row
      }












?>