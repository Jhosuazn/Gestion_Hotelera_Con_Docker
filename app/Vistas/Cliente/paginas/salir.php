<?php

session_destroy(); 

echo '<script>

	/* Al cerrar sesión se borra también la selección de reserva
	   pendiente, para que otra cuenta en este navegador no la herede */

	var nombresReserva = ["idHabitacion", "imgHabitacion", "infoHabitacion", "pagoReserva",
						  "planReserva", "personasReserva", "codigoReserva", "fechaIngreso", "fechaSalida"];

	for(var i = 0; i < nombresReserva.length; i++){

		document.cookie = nombresReserva[i] + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/";
		document.cookie = nombresReserva[i] + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC";

	}

window.location= "'.$ruta.'";

</script>';


