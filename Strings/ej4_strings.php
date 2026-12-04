<HTML>
<HEAD><TITLE> EJ4 Strings  </TITLE></HEAD>
<BODY>
<?php
 $titulo = "Introducción a la Programación Web con PHP";

 $titulo2 ="http://".strtolower(str_replace([" ", "ó"],["-", "o"],$titulo));

 echo $titulo2;

?>
</BODY>
</HTML>