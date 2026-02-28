function lockers() {
  // Hacer una solicitud AJAX para obtener el JSON
  const request = new XMLHttpRequest();
  request.open("GET", "lockers75.php");
  request.onload = function() {
    if (request.status === 200) {
      // Parsear el JSON en un objeto JavaScript
      const data = JSON.parse(request.responseText);

      // Iterar sobre los objetos y actualizar los elementos HTML correspondientes
      data.forEach(function(item, index) {
        // Actualizar el div del usuario
        const usuarioDiv = document.getElementById("uPuerta" + (index + 1));
        usuarioDiv.innerHTML = item.usuario;
        console.log(usuarioDiv);
        // Actualizar el div del estado y agregar la clase de CSS apropiada
        const estadoDiv = document.getElementById("ePuerta" + (index + 1));
        //estadoDiv.innerHTML = '';
        estadoDiv.classList.remove("libre", "ocupada", "reservada");
        switch (item.estado) {
          case 'libre':
            estadoDiv.classList.add("libre");
            estadoDiv.innerHTML = "Libre";
            break;
          case 'ocupada':
            estadoDiv.classList.add("ocupada");
            estadoDiv.innerHTML = "Ocupada";
            break;
          case 'reservada':
            estadoDiv.classList.add("reservada");
            estadoDiv.innerHTML = "Reservada";
            break;
          default:
            break;
        }
        if (item.puerta === "abierta") {
          estadoDiv.classList.add("pabierta");
        } else if (item.puerta === "cerrada") {
          estadoDiv.classList.add("pcerrada");
        }
      });
    } else {
      console.error("Error al hacer la solicitud AJAX");
    }
  };
  request.send();
}
