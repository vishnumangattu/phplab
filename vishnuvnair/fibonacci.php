<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>fibonacci series</title>
    </head>
    <body>
        <h1>fibonacci series</h1>
        <?php
            $n = 10;
            echo 'The Length of Series is'.$n;
            echo '<br>';
            $a = 0;
            $b = 1;
            echo "Fibonacci Series: ";
            for ($i = 0; $i < $n; $i++) {
                echo $a . " ";
                $c = $a + $b;
                $a = $b;
                $b = $c;
            }
        ?>
    </body>
</html>

