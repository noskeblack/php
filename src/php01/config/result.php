<?php

$my_name = htmlspecialchars($_POST["my_name"] ?? "", ENT_QUOTES);
$kibou = htmlspecialchars($_POST["kibou"] ?? "", ENT_QUOTES);
$kazu = htmlspecialchars($_POST["kazu"] ?? "", ENT_QUOTES);

print "私の名前は、" . $my_name . "です";
echo "<br />";
print "商品希望は、" . $kibou . "です";
echo "<br />";
print "商品個数は、" . $kazu . "です";
echo "<br />";
