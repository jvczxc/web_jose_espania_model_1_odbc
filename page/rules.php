<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'REGLAS';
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
        <span><?= $servername ?> | <i><?= $pageName ?></i></span><br><br>

<div class="tab" style="text-align: center;">
  <button class="nice_button" onclick="openContent(event, 'Ethics')" id="defaultOpen">Politicas de Juego</button>
  <button class="nice_button" onclick="openContent(event, 'TOS')">TOS</a></button>
  <button class="nice_button" onclick="openContent(event, 'Agreement')">Convenio</button>
</div><br>
  <div id="Ethics" class="tabcontent">
<p>Además de las pautas generales enumeradas en la Guía de ética del jugador, los jugadores también están sujetos a estas REGLAS complementarias mientras juegan el Juego y se consideran parte de la Guía de ética.</p> 
<p>Si bien de ninguna manera es una lista exhaustiva de lo que se debe y no se debe hacer en el Juego, proporciona una guía adecuada en la que los jugadores pueden determinar qué actividades son apropiadas:</p>
<dl class="numbers">
<dd>No puede usar ningún lenguaje que sea ofensivo, obsceno o inapropiado. Esto incluye, pero no se limita a, todas las formas de palabrotas, amenazas, chantaje, discusión sobre drogas recreativas, lenguaje sexualmente explícito y racismo o cualquier prejuicio. Dado que el lenguaje ofensivo puede interpretarse de muchas formas, será el mandato de <?= $servername ?> &amp; para determinar si una &ldquo;persona razonable&rdquo; se sentiría ofendido y actuaría en consecuencia.</dd>
<dt>&nbsp;</dt>
<dd>No puedes acosar a otros jugadores. El acoso se define como apuntar específicamente a otro jugador, o grupo de jugadores, para dañarlo o incomodarlo. Dado que el acoso puede adoptar muchas formas, será mandato de<?= $servername ?> &amp; para determinar si una &ldquo;persona razonable&rdquo; se sentiría acosado y actuaría en consecuencia.</dd>
<dt>&nbsp;</dt>
<dd>No puedes discriminar a otros jugadores o grupos. La discriminación es el trato que se da a una persona en función del grupo, la clase o la categoría a la que pertenece y no en función del mérito individual. Como la discriminación puede tomar muchas formas, será el mandato de <?= $servername ?> &amp; para determinar si una &ldquo;persona razonable&rdquo; se sentiría discriminado y actuaría en consecuencia.</dd>
<dt>&nbsp;</dt>
<dd>No puedes interrumpir el juego normal. Se prohíbe cualquier actividad repetida que resulte en la interrupción del juego normal. Dado que la definición del juego normal puede tomar muchas formas, será el mandato de <?= $servername ?> &amp; para determinar si una &ldquo;persona razonable&rdquo; sería incapaz de jugar normalmente y actuar en consecuencia.</dd>
<dt>&nbsp;</dt>
<dd>No puede involucrarse en un comportamiento fraudulento. El fraude es la tergiversación de hechos para beneficio personal.</dd>
<dt>&nbsp;</dt>
<dd>No puede intercambiar información de cuenta. No puede dar, recibir ni preguntar sobre la información de la cuenta (para incluir contraseñas, direcciones de correo electrónico o cualquier otra información que no esté disponible en el perfil público).</dd>
<dt>&nbsp;</dt>
<dd>No puedes operar un clan, gremio o cualquier otro grupo que viole estas REGLAS.</dd>
</dl>

</div>

<div id="Agreement" class="tabcontent">
<?= $servername ?> reconoce que estas REGLAS no incluyen todo. Otras acciones pueden ser determinadas como abuso por parte del personal de<?= $servername ?>

Nota: La violación de estas REGLAS resultará en la suspensión de la cuenta. Después del período designado (consulte la tabla a continuación). El titular de la cuenta puede solicitar que se revise la suspensión y se reactive la cuenta. Es responsabilidad del titular de la cuenta solicitar el restablecimiento.</div>
    
<div id="TOS" class="tabcontent">
    <?= $servername ?> se reserva el derecho de registrar información sobre las actividades de los jugadores en el juego. Estos registros pueden usarse para verificar reclamos de jugadores, resolución de problemas técnicos y aplicación de políticas. También pueden considerarse admisibles como prueba en un tribunal de justicia.

La Guía de ética del jugador puede ser modificada por <?= $servername ?> de vez en cuando sin su consentimiento. En tal caso, <?= $servername ?> pondrá a su disposición los términos modificados y que usted aceptará y aceptará dichos términos modificados.



Si no está de acuerdo con la Guía de ética del jugador, puede dejar de jugar el Juego. En tal caso, no se le hará ningún tipo de compensación.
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
   