<!DOCTYPE html>
<html lang='en'>
    <!--
      Rakesh Shrestha
      CSD440-T301 Server-Side Scripting
      Module 1.3 Programming Assignment
      December 6, 2026

      Purpose: My first PHP program. It uses two PHP code
      snippets inside a standard HTML page to show that
      XAMPP (Apache + PHP) is working on my computer.
     -->
  <head>

    <title> Rakesh First Program </title>
    <meta charset='utf-8'>

  </head>

  <body>

    <h1>Rakesh First Program</h1>

    <?php
     # PHP code snippet 1 start

      // Hello World using echo and print
      echo("Hello World from Rakesh! <br />\n");
      print("PHP is running on my XAMPP server. <br />\n");

      // Variables (case sensitive, start with $)
      $name   = "Rakesh";
      $course = "CSD 440";

      // Constant, the value cannot change
      define('SCHOOL', 'Bellevue University');

      echo("My name is $name. <br />\n");
      echo("I am taking $course at " . SCHOOL . ". <br />\n");

     # PHP code snippet 1 end
    ?>

    <h2>Simple Math</h2>

    <?php
     # PHP code snippet 2 start

      $var1 = 20;
      $var2 = 8;

      // Arithmetic operators
      echo("\$var1 = $var1 and \$var2 = $var2 <br />\n");
      echo("\$var1 + \$var2 = " . ($var1 + $var2) . " <br />\n");
      echo("\$var1 - \$var2 = " . ($var1 - $var2) . " <br />\n");
      echo("\$var1 * \$var2 = " . ($var1 * $var2) . " <br />\n");
      echo("\$var1 / \$var2 = " . ($var1 / $var2) . " <br />\n");
      echo("\$var1 % \$var2 = " . ($var1 % $var2) . " <br />\n");

      echo("<br />\n");

      // Increment: ++ adds 1 to the variable
      $var1++;
      echo("After \$var1++, \$var1 = $var1 <br />\n");

      // Decrement: -- subtracts 1 from the variable
      $var2--;
      echo("After \$var2--, \$var2 = $var2 <br />\n");

     # PHP code snippet 2 end
    ?>

    <p>Program finished.</p>

  </body>

</html>
