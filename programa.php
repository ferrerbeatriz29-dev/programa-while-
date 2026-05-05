<?php
/*
echo "while <br>";
$i= 11;
while ($i <=30){
    print "s=$i <br>";
    $i+=2;
}  */
/*
echo "<br> <br> while break <br>";
$i=5;
while ($i <=1000) {
      if ($i == 11) {
            break;
    }
            print "$i <br>;
            $i++;
    } */

$porta= 1;
while ($porta <=20) {
    if($porta == 18) {
        echo" varredura interrompida por segurança na porta 18";
        break;

         }

         if($porta % 5 == 0) {
            $porta++;
            continue;

             }
             echo"verificando porta $porta <br>";
             $porta++;

 }

?>

/* 
 echo "<br> <br> while break <br>";
 $i=1;
 while ($usuario <= 30) {
    if ($usuario == 23) {
        break;
     }        
        if($usuario % 4 ==0 ) {
        $usuario ++ 
        echo "analisando usuário $usuario <br>";
         $usuario++
          }




  ?>





