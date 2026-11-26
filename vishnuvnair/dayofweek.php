<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>DAY OF WEEK</title>
    </head>
    <body>
        <h1>DAY OF WEEK USING SWITCH</h1>
        <?php
           $n=10;
           echo 'the given number is '.$n;
           echo '<br>';
           switch($n)
           {
               case 1:
                echo "The Day is Sunday";
                break;
               case 2:
                echo "The Day is Monday";
                break;
               case 3:
                echo "The Day is Tuesday";
                break;
               case 4:
                echo "The Day is Wednesday";
                break;
               case 5:
                echo "The Day is Thursday";
                break;
               case 6:
                echo "The Day is Friday";
                break;
               case 7:
                echo "The Day is Saturday";
                break;
               default:
                echo "Invalid day";
                break;
           }
        ?>
    </body>
</html>



