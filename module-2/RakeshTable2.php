<!DOCTYPE html>
<html lang='en'>
    <!--
      Name:        Rakesh Shrestha
      Course:      CSD-440 Server-Side Scripting
      Assignment:  Module 2.2 Programming Assignment
      Date:        December 13, 2026
      File:        RakeshTable2.php

      Purpose:
        Display a two-dimensional HTML table of random numbers using a
        PHP nested loop.

      Notes:
        The outer loop creates each row and the inner loop creates each
        cell. The table tags (<table>, <tr>, <th>, <td>) are written as plain
        HTML. PHP is only used for the loop logic and the values, so the
        code opens and closes several PHP blocks as it goes.

      Code Attribution:
        The structure of this page is based on the Module 2 examples
        (app_020.php through app_023.php) provided by Professor Darrell
        Payne, Bellevue University. The random_int() and error_log()
        usage follows the PHP Manual at https://www.php.net/manual/en/
    -->
  <head>

    <title> Rakesh Table 2 </title>
    <meta charset='utf-8'>

    <style>
      table {
        border-collapse: collapse;
        font-family: Arial, Helvetica, sans-serif;
      }

      caption {
        font-weight: bold;
        padding: 8px;
      }

      th, td {
        border: 1px solid #000000;
        padding: 6px;
        text-align: center;
      }

      th {
        background-color: #dddddd;
      }
    </style>

  </head>

  <body>

    <?php
      // Table settings are kept in constants so the size and number
      // range can be changed in one place without touching the loops.
      const ROW_COUNT    = 8;
      const COLUMN_COUNT = 8;
      const MIN_NUMBER   = 1;
      const MAX_NUMBER   = 100;

      /**
       * Returns a random whole number between $min and $max (inclusive).
       *
       * random_int() is used first because it is the recommended random
       * number function in PHP 7 and later. It can throw an exception if
       * the server has no source of randomness, or an error if $min is
       * greater than $max. If that happens, the problem is written to the
       * PHP error log and mt_rand() is used as a backup so the page still
       * loads.
       */
      function getRandomNumber(int $min, int $max): int
      {
          try {
              return random_int($min, $max);
          } catch (Throwable $error) {
              error_log('RakeshTable2.php: random_int() failed. '
                  . $error->getMessage());

              return mt_rand(min($min, $max), max($min, $max));
          }
      }
    ?>

    <table border='1' width='500'>
      <caption>
        Two-Dimensional Table of Random Numbers
        (<?php echo(MIN_NUMBER); ?> - <?php echo(MAX_NUMBER); ?>)
      </caption>

      <thead>
        <tr>
          <th>Row / Col</th>
          <?php
            // Header row: one heading cell for each column number.
            for ($column = 1; $column <= COLUMN_COUNT; ++$column) {
          ?>
          <th><?php echo($column); ?></th>
          <?php
            }
          ?>
        </tr>
      </thead>

      <tbody>
        <?php
          // Outer loop: creates one table row per pass.
          for ($row = 1; $row <= ROW_COUNT; ++$row) {
        ?>
        <tr>
          <th><?php echo($row); ?></th>
          <?php
            // Inner loop: creates one cell per column in the current row.
            for ($column = 1; $column <= COLUMN_COUNT; ++$column) {
          ?>
          <td><?php echo(getRandomNumber(MIN_NUMBER, MAX_NUMBER)); ?></td>
          <?php
            }
          ?>
        </tr>
        <?php
          }
        ?>
      </tbody>
    </table>

    <p>
      Refresh the page to generate a new set of random numbers.
    </p>

  </body>

</html>
