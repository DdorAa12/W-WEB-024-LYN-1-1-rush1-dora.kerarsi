<?php

function colle($x, $y)
{
    function print_row($x){
    {

        for ($i = 1; $i <= $x; $i++) {

            if ($i == 1 && $x > 1 )
                echo "A";
            else if ($x == 1 || $i >= 1 && $i < $x)
                echo "B";
            else if ($i == $x )
                echo "C";
            }

        }
        echo PHP_EOL;
    }
    //affichage d'une ligne avec un A au début et un B a la fin


    function print_col($y)
    {
        $x = &$x;
        $esp = esp($x - 2);
        for ($j = 0; $j <= ($y- 2); $j++) {
            echo "B" .  $esp. "B";
        }
    }//affichage des collone avec l'espace proportionelle 


    function esp($nb){
    
        $esp = " ";
        for ($i = 0; $i >= $nb; $i++) {
            $esp = " " . $esp;
        }
        return $esp;
    }//fct des espaces

    print_row($x);
    print_col($y);
    print_row($x);
}


colle(10 , 10);