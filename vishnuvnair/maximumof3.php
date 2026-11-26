<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Maximum of 3</title>
    </head>
    <body>
        <h1>Maximum of 3</h1>
        <?php
           $a=10;
           $b=15;
           $c=12;
           echo 'the A is'.$a;
           echo '<br>';
           echo 'the B is'.$b;
           echo '<br>';
           echo 'the C is'.$c;
           echo '<br>';
           if($a>$b||$a>$c)
           {
               echo 'A is maximum';
           }
           else if($b>$a||$b>$c)
           {
               echo 'B is maximum';
           }
           else
           {
               echo 'C is maximum';
           }
        ?>
    </body>
</html>

