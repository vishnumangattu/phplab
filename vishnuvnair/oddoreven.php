<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>odd or even</title>
    </head>
    <body>
        <h1>ODD OR EVEN</h1>
        <?php
           $n=10;
           echo 'the given number'.$n;
           echo '<br>';
           if($n%2==0)
           {
               echo 'the '.$n.' is even';
           }
           else
           {
               echo 'the '.$n.' is odd';
           }
        ?>
    </body>
</html>

