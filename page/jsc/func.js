// function envio(){
	// var Typo_1 = document.getElementById('submit').value;
	// var UserID_var = document.getElementById('UserID_I').value;
	// var Pass1_var = document.getElementById('Password_I').value;
	// var email_var = document.getElementById('email_I').value;
	// var nombre_var = document.getElementById('nombre_I').value;
	// var apellido_var = document.getElementById('apellido_I').value;
	// var Repitpw_var = document.getElementById('Repitpw_I').value;


	// var perimetros = {
		// 'button_sign_up'   : Typo_1,
		// 'UserID'   : UserID_var,
		// 'Password'    : Pass1_var,
		// 'email'    : email_var,
		// 'nombre'   : nombre_var,
		// 'apellido' : apellido_var,
		// 'Repitpw'  : Repitpw_var
	// };
	// $.ajax({
		// data: perimetros,
		// url: './includes/r_func.php',
		// type: 'POST',
		// success: function(response){
			// $('#per').html(response);
		// }
	// });
// }

// BARNER_gif,
$.ajax({
	
	url: './includes/1.php',
	type: 'POST',
	success: function(response){
		$('#BARNER_gif').html(response);
	}
});
// fondo_1,
$.ajax({
	
	url: './includes/2.php',
	type: 'POST',
	success: function(response){
		$('#fondo_1').html(response);
	}
});
// fondo_2,
$.ajax({
	
	url: './includes/3.php',
	type: 'POST',
	success: function(response){
		$('#fondo_2').html(response);
	}
});
// fondo_3,
$.ajax({
	
	url: './includes/4.php',
	type: 'POST',
	success: function(response){
		$('#fondo_3').html(response);
	}
});
// fondo_4,
$.ajax({
	
	url: './includes/5.php',
	type: 'POST',
	success: function(response){
		$('#fondo_4').html(response);
	}
});
// fondo_5,
$.ajax({
	
	url: './includes/6.php',
	type: 'POST',
	success: function(response){
		$('#fondo_5').html(response);
	}
});
// fondo_6,
$.ajax({
	
	url: './includes/7.php',
	type: 'POST',
	success: function(response){
		$('#fondo_6').html(response);
	}
});
// fondo_7,
$.ajax({
	
	url: './includes/8.php',
	type: 'POST',
	success: function(response){
		$('#fondo_7').html(response);
	}
});
// fondo_8,
$.ajax({
	
	url: './includes/9.php',
	type: 'POST',
	success: function(response){
		$('#fondo_8').html(response);
	}
});
// fondo_9,
$.ajax({
	
	url: './includes/10.php',
	type: 'POST',
	success: function(response){
		$('#fondo_9').html(response);
	}
});
// fondo_10,
$.ajax({
	
	url: './includes/11.php',
	type: 'POST',
	success: function(response){
		$('#fondo_10').html(response);
	}
});
// logo,
$.ajax({
	
	url: './includes/12.php',
	type: 'POST',
	success: function(response){
		$('#logo').html(response);
	}
});
// model,
$.ajax({
	
	url: './includes/13.php',
	type: 'POST',
	success: function(response){
		$('#model').html(response);
	}
});
// rangap,
$.ajax({
	
	url: './includes/14.php',
	type: 'POST',
	success: function(response){
		$('#rangap').html(response);
	}
});
// paypal,
$.ajax({
	
	url: './includes/15.php',
	type: 'POST',
	success: function(response){
		$('#paypal').html(response);
	}
});
// edit_links_DC,
$.ajax({
	
	url: './includes/16.php',
	type: 'POST',
	success: function(response){
		$('#edit_links_DC').html(response);
	}
});
// edit_links_FC,
$.ajax({
	
	url: './includes/17.php',
	type: 'POST',
	success: function(response){
		$('#edit_links_FC').html(response);
	}
});
// edit_links_WP,
$.ajax({
	
	url: './includes/18.php',
	type: 'POST',
	success: function(response){
		$('#edit_links_WP').html(response);
	}
});
// droplist,
$.ajax({
	
	url: './includes/19.php',
	type: 'POST',
	success: function(response){
		$('#droplist').html(response);
	}
});
// notices,
$.ajax({
	
	url: './includes/20.php',
	type: 'POST',
	success: function(response){
		$('#notices').html(response);
	}
});
// eventos,
$.ajax({
	
	url: './includes/21.php',
	type: 'POST',
	success: function(response){
		$('#eventos').html(response);
	}
});
// rules_publicas,
$.ajax({
	
	url: './includes/22.php',
	type: 'POST',
	success: function(response){
		$('#rules_publicas').html(response);
	}
});
// rules_staff,
$.ajax({
	
	url: './includes/23.php',
	type: 'POST',
	success: function(response){
		$('#rules_staff').html(response);
	}
});
// disables,
$.ajax({
	
	url: './includes/24.php',
	type: 'POST',
	success: function(response){
		$('#disables').html(response);
	}
});
// link_imagenes,
$.ajax({
	
	url: './includes/25.php',
	type: 'POST',
	success: function(response){
		$('#link_imagenes').html(response);
	}
});
// face,
$.ajax({
	
	url: './includes/26.php',
	type: 'POST',
	success: function(response){
		$('#face').html(response);
	}
});
// link_mega,
$.ajax({
	
	url: './includes/27.php',
	type: 'POST',
	success: function(response){
		$('#link_mega').html(response);
	}
});
// link_mega_Contador,
$.ajax({
	
	url: './includes/28.php',
	type: 'POST',
	success: function(response){
		$('#link_mega_Contador').html(response);
	}
});
// link_media,
$.ajax({
	
	url: './includes/29.php',
	type: 'POST',
	success: function(response){
		$('#link_media').html(response);
	}
});
// link_media_Contador,
$.ajax({
	
	url: './includes/30.php',
	type: 'POST',
	success: function(response){
		$('#link_media_Contador').html(response);
	}
});
// link_google,
$.ajax({
	
	url: './includes/31.php',
	type: 'POST',
	success: function(response){
		$('#link_google').html(response);
	}
});
// link_google_Contador,
$.ajax({
	
	url: './includes/32.php',
	type: 'POST',
	success: function(response){
		$('#link_google_Contador').html(response);
	}
});
// ruleta,
$.ajax({
	
	url: './includes/33.php',
	type: 'POST',
	success: function(response){
		$('#ruleta').html(response);
	}
});
// nombresvs,
$.ajax({
	
	url: './includes/34.php',
	type: 'POST',
	success: function(response){
		$('#nombresvs').html(response);
	}
});
// Caracteristicas
$.ajax({
	
	url: './includes/35.php',
	type: 'POST',
	success: function(response){
		$('#Caracteristicas').html(response);
	}
});
// NvMax
$.ajax({
	
	url: './includes/36.php',
	type: 'POST',
	success: function(response){
		$('#NvMax').html(response);
	}
});

