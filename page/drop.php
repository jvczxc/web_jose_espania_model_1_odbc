<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'Drop List';
    $root = $_SERVER['DOCUMENT_ROOT'];
    $suc = $_COOKIE['suc'];
    $errors = $_COOKIE['errors'];

    require_once $root . '/template/header.php';
    require_once $root . '/settings/conn.php';

    ?>
    <title><?= $servername ?> | <?= $pageName ?></title>

 <?php require_once $root . '/template/body.php';    ?>
  <aside id="right" class="mainside">
  <div id="page-character" class="mainbox page page-character">
	<div id="content_ajax">
  <div class='content_header border_box'>
        <span><?= $servername ?> | <i><?= $pageName ?></i></span> <br><br>
<div class="tab" style="text-align: center;">
  <button class="nice_button" onclick="openContent(event, 'D-WATER')">D-WATER</button>
  <button class="nice_button" onclick="openContent(event, 'DD1')">DD1</button>
  <button class="nice_button" onclick="openContent(event, 'DD2')">DD2</button>
  <button class="nice_button" onclick="openContent(event, 'JUNGLA')">JUNGLA</button>
  <button class="nice_button" onclick="openContent(event, 'VR/PR')">VR/PR</button>
  <button class="nice_button" onclick="openContent(event, 'KANOS')" id="defaultOpen">KANOS</button>
  <button class="nice_button" onclick="openContent(event, 'ALTARES')">ALTARES</button>
  <button class="nice_button" onclick="openContent(event, 'DUNGEONS')" id="defaultOpen">DUNGEONS</button>
  <button class="nice_button" onclick="openContent(event, 'BOSSES')">BOSSES</button>
  <button class="nice_button" onclick="openContent(event, 'BOLSAS')">BOLSAS</button>
</div><br>
<h6>Selecciona el botom para ver el Drop.</h6> 

<div id="D-WATER" class="tabcontent">
<button type="button" class="collapsible nice_button">DROPS</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Monedas Lv1 25%</p>
<p>Lapis Casco Lv1 20%</p>
<p>Lapis Casco Lv2 10%</p>
</div><br><br>      
</div>

<div id="DD1" class="tabcontent">
<button type="button" class="collapsible nice_button">DROPS</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Monedas Lv1 25%</p>
<p>AP [5] 25%</p>
<p>Encantos de Armas 30%</p>
<p>Lapisias de Ataque 30%</p>
</div><br><br>      
</div>

<div id="DD2" class="tabcontent">
<button type="button" class="collapsible nice_button">DROPS</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p> Monedas Lv2 25%</p>
<p>AP [5] 25%</p>
<p>Lapis Lv7 20%</p>
</div><br><br>      
</div>

<div id="JUNGLA" class="tabcontent">
<button type="button" class="collapsible nice_button">DROPS</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Monedas Lv1 25%</p>
<p>AP [5] 25%</p>
<p>Encantos de Armadura 30%</p>
<p>Lapisias de Defensa 30%</p>
</div><br><br>      
</div>

<div id="VR/PR" class="tabcontent">
<button type="button" class="collapsible nice_button">DROPS</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Monedas Lv3 25%</p>
<p>AP [10] 25%</p>
<p>GM Link 5%</p>
</div><br><br>      
</div>

<div id="KANOS" class="tabcontent">
<button type="button" class="collapsible nice_button">Golems</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Monedas Lv3 25%</p>
<p>GMRR 5%</p>
<p>AP [10] 25%</p>
<p>Duales Lv5 25%</p>
</div><br><br>      

<button type="button" class="collapsible nice_button">Elementales</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Anillos de Poder 5% (Quest)</p>
<p>Duales Lv6 15%</p>
</div><br><br>      
</div>
 
<div id="ALTARES" class="tabcontent">
<button type="button" class="collapsible nice_button">DROPS</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Runa Doble Kill 20%</p>
<p>Malla de Mithril 10% (Quest)</p>
</div><br><br>      
</div>

<div id="DUNGEONS" class="tabcontent">
<button type="button" class="collapsible nice_button">D1</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Fortune Bags 15%</p>
<p>AP [5] 25%</p>
<p>AP [10] 25%</p>
<p>AP [20] 25%</p>
</div><br><br>      


<button type="button" class="collapsible nice_button">D2</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Fortune Bags 15%</p>
<p>AP [5] 25%</p>
<p>AP [10] 25%</p>
<p>AP [20] 25%</p>
</div><br><br> 


<button type="button" class="collapsible nice_button">GREENDIETA</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Fortune Bags 15%</p>
<p>AP [5] 25%</p>
<p>AP [10] 25%</p>
<p>AP [20] 25%</p>

<p>CAJAS</p>
<p>Debuff Lapis Lv6 5%</p>
<p>Martillo del Creador 10% (Quest)</p>
</div><br><br>      


<button type="button" class="collapsible nice_button">CAELUM SACRA</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Fortune Bags 15%</p>
<p>AP [5] 25%</p>
<p>AP [10] 25%</p>
<p>AP [20] 25%</p>
<p>Alas de Angel 10% (Quest)</p>
</div><br><br>      


<button type="button" class="collapsible nice_button">ISLA DEL OLVIDO</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Lapis de Joyeria 15%</p>
<p>Fortune Bags 15%</p>
<p>AP [10] 25%</p>

<p>CAJAS</p>
<p>Lapis de Joyeria 5%</p>
<p>AP [10] 5%</p>

<p>MINIS</p>
<p>Estrella Puro Corazon 40%</p>
<p>Anillo Regnum Veloz 5%</p>
</div><br><br>      


<button type="button" class="collapsible nice_button">GBR</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>AP [5] 25%</p>
<p>AP [10] 25%</p>
<p>AP [20] 25%</p>
<p>Fortune Bags 25%</p>
<p>Helados 20%</p>
</div><br><br>      
</div>


<div id="BOSSES" class="tabcontent">
<button type="button" class="collapsible nice_button">KIMURAKU</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>x3 Accesorios Regnum</p>
<p>x3 Flash Lv3</p>
<p>Debuff Lapis Lv7</p>
<p>AP [5K]</p>
</div><br><br>      


<button type="button" class="collapsible nice_button">SERAFIN</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>x3 Accesorios Regnum</p>
<p>x3 Flash Lv3</p>
<p>Debuff Lapis Lv7</p>
<p>AP [5K]</p>
</div><br><br> 


<button type="button" class="collapsible nice_button">DIOS EXIEL</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>x3 Accesorios Regnum</p>
<p>x3 Flash Lv3</p>
<p>Debuff Lapis Lv7</p>
<p>AP [5K]</p>
</div><br><br> 
    
<button type="button" class="collapsible nice_button">ALES</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Pieza de Set Lv70</p>
<p>Arma Lv70</p>
<p>x2 Elementos Lv2 +5</p>
<p>AP [10K]</p>
<p>Nick a Color 50%</p>
</div><br><br>      

<button type="button" class="collapsible nice_button">DENTATUS</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Pieza de Set Lv70</p>
<p>Arma Lv70</p>
<p>x2 Elementos Lv2 +5</p>
<p>AP [10K]</p>
<p>Nick a Color 50%</p>
</div><br><br>  

<button type="button" class="collapsible nice_button">SECRETA</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Pieza de Set Lv70</p>
<p>Arma Lv70</p>
<p>x2 Elementos Lv2 +5</p>
<p>AP [10K]</p>
<p>Nick a Color 50%</p>
</div><br><br>  

<button type="button" class="collapsible nice_button">LUMEN</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>Pieza de Set Lv70</p>
<p>Arma Lv70</p>
<p>x2 Elementos Lv2 +5</p>
<p>AP [10K]</p>
<p>Nick a Color 50%</p>
</div><br><br>  
</div>
   
<div id="BOLSAS" class="tabcontent">
<button type="button" class="collapsible nice_button">BOLSA LV1</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>DPoint [5] - 10%</p>
<p>DPoint [10] - 10%</p>
<p>Coin Lv1 - 50%</p>
<p>Linking Hammer Lv2 - 50%</p>
<p>IceCreams - 5%</p>
<p>Operator Exclusive - 10%</p>
<p>Bolsa de la Fortuna Lv2 - 5%</p>
</div><br><br>      


<button type="button" class="collapsible nice_button">BOLSA LV2</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>DPoint [5] - 10%</p>
<p>DPoint [10] - 10%</p>
<p>Coin Lv1 - 50%</p>
<p>Coin Lv2 - 40%</p>
<p>Linking Hammer Lv2 - 50%</p>
<p>Linking Hammer Lv3 - 40%</p>
<p>IceCreams - 5%</p>
<p>Operator Exclusive - 15%</p>
<p>Bolsa de la Fortuna Lv3 - 5%</p>
</div><br><br>   


<button type="button" class="collapsible nice_button">BOLSA LV3</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>DPoint [5] - 10%</p>
<p>DPoint [10] - 10%</p>
<p>DPoint [20] - 10%</p>
<p>Coin Lv1 - 50%</p>
<p>Coin Lv2 - 40%</p>
<p>Coin Lv3 - 30%</p>
<p>Linking Hammer Lv2 - 50%</p>
<p>Linking Hammer Lv3 - 40%</p>
<p>Linking Hammer Lv4 - 30%</p>
<p>IceCreams - 5%</p>
<p>Operator Exclusive - 20%</p>
</div><br><br>   
</div>
	
      <script>
function openContent(evt, contentName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(contentName).style.display = "block";
  evt.currentTarget.className += " active";
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();

var coll = document.getElementsByClassName("collapsible");
var i;

for (i = 0; i < coll.length; i++) {
  coll[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var content = this.nextElementSibling;
    if (content.style.display === "block") {
      content.style.display = "none";
    } else {
      content.style.display = "block";
    }
  });
}

</script>

  </aside> </aside>
 
<?php require_once $root . '/template/footer.php';    ?>