<!DOCTYPE html>

<html lang="en" class="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
 <?php

    session_start();
    $pageName = 'FAQ';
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
        <span><?= $servername ?> | <i><?= $pageName ?></i></span>
        <br><br>

  <div class="tab" style="text-align: center;">
<button class="nice_button" onclick="openContent(evento, 'General')" id="defaultOpen">Preguntas generales</button>
<button class="nice_button" onclick="openContent(event, 'Technical')">Preguntas técnicas</a></button>
<button class="nice_button" onclick="openContent(event, 'Game')">Preguntas del juego</button>
</div><br>
<h6>Haga clic en una pregunta para mostrar la respuesta.</h6> 

<div id="General" class="tabcontent">

<button type="button" class="collapsible nice_button">¿Que es Shaiya?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Shaiya es un juego de rol multijugador masivo en línea (MMORPG). Los jugadores ingresan a un mundo donde pueden socializar y jugar con miles de personas simultáneamente. El escenario se basa en la fantasía, donde los jugadores luchan contra monstruos y entre sí.</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">¿Cuántas facciones diferentes hay en Shaiya?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Hay dos facciones en guerra en Shaiya, la Alianza de la Luz y la Unión de la Furia. Las dos razas que componen la Alianza de la Luz son los Humanos y los Elfos. La Unión de Furia está formada por Vail y Nordein (Deatheaters).</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">¿Cuántas clases diferentes hay en Shaiya?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Cada facción tiene 6 Clases para elegir.</p>

<p>Alianza de la Luz: Ranger, Arquero, Luchador, Defensor, Mago y Sacerdote.</p>

<p>Unión de Furia: Asesino, Cazador, Guerrero, Guardián, Oráculo y Pagano.</p>
</div><br><br>



<button type="button" class="bonito_botón plegable">Después de comprar artículos en el Centro comercial de artículos del sitio web, ¿dónde puedo reclamarlos?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Los artículos comprados en el Item Mall del sitio web no aparecen en el inventario de tu personaje como lo hacen los artículos comprados en el Item Mall del juego. Deberá ir a un cajero bancario y abrir su banco para reclamar artículos comprados en el sitio web Item Mall. Es posible que debas volver a iniciar sesión si ya iniciaste sesión en el juego durante la compra.</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">Compré un artículo que tenía un descuento, ¿dónde está mi descuento?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Los reembolsos en compras tardan hasta 10 días a partir de la fecha de compra para ser distribuidos. Consulte los detalles de la promoción en nuestro sitio web o en la publicación del foro para obtener detalles específicos.</p>
</div><br><br>



<button type="button" class="bonito_botón plegable">¿Este juego es gratis?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Sí. <?= $servername ?> es gratis para DESCARGAR y jugar. Siempre lo ha sido y siempre lo será.</p>
</div><br><br>



<button type="button" class="bonito_botón plegable">¿Cómo puedo jugar?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Simplemente regístrese para obtener una cuenta <a href="../page/register.php">aquí</a>. Entonces DESCARGAR el juego <a href="../page/DESCARGAR.php">aquí</a>.</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">Tengo una pregunta o un problema que no está cubierto en esta página de preguntas frecuentes. ¿Qué debo hacer?</botón>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Si las preguntas frecuentes o nuestro sitio web no lo ayudan con su problema en particular, es posible que desee buscar ayuda de otros jugadores en la discordia. Usted puede encontrarlos aquí. Si aún no puede resolver el problema, puede ponerse en contacto con uno de nuestros representantes de servicio al cliente (Game Masters) en nuestra página <a href="../page/SOPORTE.php">SOPORTE</a>.< /p>
</div><br><br>



</div>

<div id="Technical" class="tabcontent">

<button type="button" class="bonito_botón plegable">¿Shaiya se ejecuta en Mac OS?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. No proporcionamos ningún SOPORTE para el sistema operativo Mac. Tampoco planeamos proporcionar esto en el futuro.</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">No puedo iniciar sesión en mi cuenta, ¿qué debo hacer ahora?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Asegúrate de escribir correctamente el nombre de tu cuenta y no el nombre de tu personaje. Los nombres de cuenta distinguen entre mayúsculas y minúsculas. Luego, asegúrese de escribir su contraseña correctamente también, las contraseñas también distinguen entre mayúsculas y minúsculas.</p><br>
<p>También puede probar y restablecer su contraseña <a href="../page/resetpass.php">que se puede hacer aquí.</a></p>
</div><br><br>

<button type="button" class="collapsible nice_button">¿Cuáles son los requisitos del sistema para<?= $servername ?>?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<table class='nice_table'>
  <tr>    
  </tr>
   <tr>
    <td width='30%'>OS</td>
    <td>Windows 7/8/10</td>
  </tr>
  <tr>
    <td width='30%'>CPU</td>
    <td>Intel Core 2 Duo E8400(Intel),Athlon 200GE(AMD)</td>
  </tr>
  <tr>
    <td width='30%'>GPU</td>
    <td>Intel HD 4000,Radeon R5 200</td>
  </tr>
  <tr>
    <td width='30%'>RAM</td>
    <td>4 GB of RAM or more</td>
  </tr>
   <tr>
    <td width='30%'>VRAM</td>
    <td>1 GB of VRAM or more</td>
  </tr>
  <tr>
    <td width='30%'>DIRECTX</td>
    <td>9.0c or better</td>
  </tr>
    <tr>
    <td width='30%'>DRIVE SPACE</td>
    <td>5 GB of HDD space, plus additional for new game content</td>
  </tr>
</table>
</div><br><br>

<button type="button" class="bonito_botón plegable">Cuando intento jugar, el Lanzador me da el error: "No se puede conectar al servidor 12029c37".</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Este problema de conexión se debe a una dirección IP antigua o en caché. Restablezca su dirección IP por:</p>
<br>
<p>1.En XP: haga clic en Inicio y seleccione Ejecutar. Escriba "CMD" y presione ENTRAR / En Vista: haga clic en Windows, escriba "CMD" en el cuadro de búsqueda y presione ENTRAR.</p>
<p>2.En el shell de comandos (parece DOS) escriba: ipconfig /flushdns</p>
<p>3.Presione ENTER</p>
<p>4.Cierre la ventana de comandos.</p>
<p>5.También puede intentar deshabilitar su conexión de red y volver a habilitarla en Windows. Si tiene un enrutador externo, intente reiniciarlo. Entonces comienza Shaiya. Si esto no parece ayudar, intente los pasos en la siguiente entrada...</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">¿Por qué aparece el error “Falló DESCARGAR: no se puede leer el archivo. c25” cuando trato de jugar <?= $servername ?>?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Este problema de conexión suele ser culpa del firewall o del software antivirus. Intente alternar sus cortafuegos (si están activados, desactívelos, si están desactivados, actívelos) e intente estos pasos:</p>
<br>
<p>1.Si tiene habilitado el Firewall de Windows, configúrelo para permitir Shaiya.</p>
<p>2.Si está en Windows Vista, asegúrese de que permitirá Shaiya.</p>
<p>3.Si tiene algún firewall o programas antivirus (ZoneAlarm, McAfee, Symantec, etc.), asegúrese de que no estén bloqueando a Shaiya.</p>
<p>4.Si está enrutando a través de una red INICIO o una empresa, asegúrese de que la red no esté bloqueando Shaiya o el acceso entre redes.</p>
<p>5. Si utiliza Windows Vista 64 (64 bits, no 32 bits), es posible que tenga un problema de incompatibilidad con Shaiya. Actualmente no existe una solución alternativa para Vista de 64 bits.</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">Intento jugar a Shaiya, pero mi computadora sigue reiniciando. ¿Alguna sugerencia?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Cuando cualquier programa apaga repetidamente su computadora, es probable que esté ejecutando Windows XP y Windows esté en conflicto. En Windows XP, la configuración predeterminada es que la computadora se reinicie automáticamente cuando ocurre un error fatal. (Bastante inútil si está tratando de solucionar problemas, ¿no es así?) Para cambiar la configuración de recuperación y desactivar el reinicio automático:</p>
<br>
<p>1.Haga clic derecho en Mi PC y luego haga clic en Propiedades.</p>
<p>2.Haga clic en la pestaña Avanzado.</p>
<p>3.En Inicio y recuperación, haga clic en Configuración para abrir el cuadro de diálogo Inicio y recuperación.</p>
<p>4.Desmarque la casilla de verificación Reiniciar automáticamente y haga clic en Aceptar la cantidad de veces necesaria.</p>
<p>5.Reinicie su computadora para que la configuración surta efecto. Ahora, cuando ocurra un error fatal, al menos lo verás y no provocará un reinicio automático. Todavía tiene que resolver qué está causando el problema, pero al menos tendrá un punto de partida.</p>
</div><br><br>
</div>

<div id="Game" class="tabcontent">

<button type="button" class="collapsible nice_button">¿Cómo puedo aumentar mis posibilidades de vincular mi Lapis y artículos?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Durante nuestras ESCALAS mensuales, a menudo ofreceremos un enlace de GM en el nivel superior; de lo contrario, puedes esperar hasta que tu facción haya ganado la Bendición de la Diosa. La bendición de la diosa combinada con un buen martillo de enlace de nuestro centro comercial de artículos te dará la mejor oportunidad de vincular con éxito tu lapislázuli y el artículo. Asegúrate de tener un amuleto de la suerte en tu inventario para evitar que algo se rompa.</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">¿Cuáles son los diferentes modos de juego en Shaiya?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Hay 4 modos en total. El primero es el modo fácil. El modo fácil es como un modo tutorial en el que puedes subir de nivel más rápido, pero tu nivel tiene un límite de 30. Obtienes 5 puntos de estadísticas y 3 de habilidad por nivel.</p><br>

<p>El modo normal es donde comenzarán la mayoría de los jugadores que están familiarizados con los MMORPG. No subirás de nivel tan rápido como en el modo fácil, pero se quita la tapa. Los personajes del modo normal pueden equipar Dread Armor. Ganas 5 puntos de estadística y 3 de habilidad por nivel.</p><br>

<p>El Modo Difícil se desbloquea una vez que hayas nivelado un personaje en Modo Normal a 40. Este modo requiere más experiencia para subir de nivel que el Modo Normal. Pero podrás usar armadura Legend. También ganas 7 puntos de estadísticas y 4 de habilidad por nivel.</p><br>

<p>Ultimate Mode es el último modo y se desbloquea una vez que hayas nivelado a un personaje en modo difícil a 40. Este modo requiere incluso más experiencia que el modo difícil para subir de nivel. Ganas 9 puntos de habilidad Stat 5 por nivel. Pero si mueres, solo tienes 3 minutos para resucitar o tu personaje será eliminado y deberás comenzar de nuevo.</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">¿Cómo tomo una captura de pantalla?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Presione el botón [PrtScrn] en su teclado. Esto guardará una captura de pantalla de la ventana de su juego en la carpeta instalada de Shaiya en la subcarpeta "Capturas de pantalla".</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">¿Cómo oculto la interfaz de usuario mientras estoy en el juego?</button>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Presiona [F11] para ocultar la interfaz de usuario mientras estás en el juego. También puede presionar [F10] para acceder a la vista en primera persona.</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">Dejé una misión y no puedo retomarla. ¿Qué hago?</botón>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Tendrás que enviar un ticket de contacto para que nuestro personal reactive la búsqueda para ti nuevamente.</p>
</div><br><br>

<button type="button" class="bonito_botón plegable">Intenté participar en una promoción de marketing o ventas, pero no puedo encontrar lo que se suponía que debía obtener. ¿Dónde está?</botón>
<div style="display: none;margin-top: 10px;margin-bottom: 10px;">
<p>A. Todos los artículos adquiridos a través de promociones de marketing o ventas se pueden encontrar en su banco. Para acceder a su banco, tendrá que ir a un NPC de cajero bancario. Hay varios de ellos, pero los más fáciles de encontrar están en Iris o Apulune, las principales ciudades de las dos facciones.</p>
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