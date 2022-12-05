function lockers() {
    $.ajax({
        url: 'lockers.php',
        success: function (response) {
            console.log(response);
            let locks = JSON.parse(response);
            console.log(locks);
            let x = Object.keys(locks).length;
            console.log(x);
            console.log(locks[0]['status']);
            console.log(locks[0]['usuario']);
            console.log(locks[0]['puerta']);
            for (i = 0; i <= x - 1; i++) {
                if (i == 1) {
                    let status2 = locks[i]['status'];
                    let usuario2 = locks[i]['usuario'];
                    let puerta2 = locks[i]['puerta'];

                    if (status2 == 0) {
                        document.getElementById('ePuerta2').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status2 == 1) {
                        document.getElementById('ePuerta2').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status2 == 2) {
                        document.getElementById('ePuerta2').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta2').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario2 === "") {
                        document.getElementById('uPuerta2').textContent = "Sin Usuario";
                        //console.log(usuario5Def);

                    } else {
                        document.getElementById('uPuerta2').textContent = usuario2;
                    }

                    if (status2 == "0") {
                        if($("#ePuerta2").hasClass("pcerrada")){
                           // alert("Hola");
                            $("#ePuerta2").removeClass("pcerrada");
                            $("#ePuerta2").addClass("pabierta");
                        }else if($("#ePuerta2").hasClass("pabierta")){
                            
                            $("#ePuerta2").removeClass("pabierta");
                            $("#ePuerta2").addClass("pcerrada");
                        }
                        $("#ePuerta2").removeClass("pabierta");
                        $("#ePuerta2").addClass("pcerrada");
                    } else if (status2 == "1") {
                        $("#ePuerta2").removeClass("pcerrada");
                        $("#ePuerta2").addClass("pabierta");
                    } else {
                        $("#ePuerta2").removeClass("pabierta");
                        $("#ePuerta2").removeClass("pcerrada");
                        $("#ePuerta2").addClass("preservada");
                    }
                } else if (i == 2) {
                    let status3 = locks[i]['status'];
                    let usuario3 = locks[i]['usuario'];
                    let puerta3 = locks[i]['puerta'];

                    if (status3 == 0) {
                        document.getElementById('ePuerta3').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status3 == 1) {
                        document.getElementById('ePuerta3').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status3 == 2) {
                        document.getElementById('ePuerta3').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta3').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario3 === "") {
                        document.getElementById('uPuerta3').textContent = "Sin Usuario";
                        //console.log(usuario5Def);

                    } else {
                        document.getElementById('uPuerta3').textContent = usuario3;
                    }

                    if (status3 == "0") {
                        $("#ePuerta3").removeClass("pabierta");
                        $("#ePuerta3").addClass("pcerrada");
                    } else if (status3 == "1") {
                        $("#ePuerta3").removeClass("pcerrada");
                        $("#ePuerta3").addClass("pabierta");
                    } else {
                        $("#ePuerta3").removeClass("pabierta");
                        $("#ePuerta3").removeClass("pcerrada");
                    }
                } else if (i == 3) {
                    let status4 = locks[i]['status'];
                    let usuario4 = locks[i]['usuario'];
                    let puerta4 = locks[i]['puerta'];

                    if (status4 == 0) {
                        document.getElementById('ePuerta4').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status4 == 1) {
                        document.getElementById('ePuerta4').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status4 == 2) {
                        document.getElementById('ePuerta4').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta4').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario4 === "") {
                        document.getElementById('uPuerta4').textContent = "Sin Usuario";
                        //console.log(usuario5Def);

                    } else {
                        document.getElementById('uPuerta4').textContent = usuario4;
                    }

                    if (status4 == "0") {
                        $("#ePuerta4").removeClass("pabierta");
                        $("#ePuerta4").addClass("pcerrada");
                    } else if (status4 == "1") {
                        $("#ePuerta4").removeClass("pcerrada");
                        $("#ePuerta4").addClass("pabierta");
                    } else {
                        $("#ePuerta4").removeClass("pabierta");
                        $("#ePuerta4").removeClass("pcerrada");
                    }
                } else if (i == 4) {
                    let status5 = locks[i]['status'];
                    let usuario5 = locks[i]['usuario'];
                    let puerta5 = locks[i]['puerta'];

                    if (status5 == 0) {
                        document.getElementById('ePuerta5').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status5 == 1) {
                        document.getElementById('ePuerta5').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status5 == 2) {
                        document.getElementById('ePuerta5').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta5').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario5 === "") {
                        document.getElementById('uPuerta5').textContent = "Sin Usuario";
                        //console.log(usuario5Def);

                    } else {
                        document.getElementById('uPuerta5').textContent = usuario5;
                    }

                    if (status5 == "0") {
                        $("#ePuerta5").removeClass("pabierta");
                        $("#ePuerta5").addClass("pcerrada");
                    } else if (status5 == "1") {
                        $("#ePuerta5").removeClass("pcerrada");
                        $("#ePuerta5").addClass("pabierta");
                    } else {
                        $("#ePuerta5").removeClass("pabierta");
                        $("#ePuerta5").removeClass("pcerrada");
                    }
                } else if (i == 5) {
                    let status6 = locks[i]['status'];
                    let usuario6 = locks[i]['usuario'];
                    let puerta6 = locks[i]['puerta'];

                    if (status6 == 0) {
                        document.getElementById('ePuerta6').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status6 == 1) {
                        document.getElementById('ePuerta6').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status6 == 2) {
                        document.getElementById('ePuerta6').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta6').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario6 === "") {
                        document.getElementById('uPuerta6').textContent = "Sin Usuario";
                        //console.log(usuario5Def);

                    } else {
                        document.getElementById('uPuerta6').textContent = usuario6;
                    }

                    if (status6 == "0") {
                        $("#ePuerta6").removeClass("pabierta");
                        $("#ePuerta6").addClass("pcerrada");
                    } else if (status6 == "1") {
                        $("#ePuerta6").removeClass("pcerrada");
                        $("#ePuerta6").addClass("pabierta");
                    } else {
                        $("#ePuerta6").removeClass("pabierta");
                        $("#ePuerta6").removeClass("pcerrada");
                    }
                } else if (i == 6) {
                    let status7 = locks[i]['status'];
                    let usuario7 = locks[i]['usuario'];
                    let puerta7 = locks[i]['puerta'];

                    if (status7 == 0) {
                        document.getElementById('ePuerta7').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status7 == 1) {
                        document.getElementById('ePuerta7').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status7 == 2) {
                        document.getElementById('ePuerta7').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta7').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario7 === "") {
                        document.getElementById('uPuerta7').textContent = "Sin Usuario";
                        //console.log(usuario5Def);

                    } else {
                        document.getElementById('uPuerta7').textContent = usuario7;
                    }

                    if (status7 == "0") {
                        $("#ePuerta7").removeClass("pabierta");
                        $("#ePuerta7").addClass("pcerrada");
                    } else if (status7 == "1") {
                        $("#ePuerta7").removeClass("pcerrada");
                        $("#ePuerta7").addClass("pabierta");
                    } else {
                        $("#ePuerta7").removeClass("pabierta");
                        $("#ePuerta7").removeClass("pcerrada");
                    }
                } else if (i == 7) {
                    let status8 = locks[i]['status'];
                    let usuario8 = locks[i]['usuario'];
                    let puerta8 = locks[i]['puerta'];

                    if (status8 == 0) {
                        document.getElementById('ePuerta8').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status8 == 1) {
                        document.getElementById('ePuerta8').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status8 == 2) {
                        document.getElementById('ePuerta8').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta8').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario8 === "") {
                        document.getElementById('uPuerta8').textContent = "Sin Usuario";
                        //console.log(usuario5Def);

                    } else {
                        document.getElementById('uPuerta8').textContent = usuario8;
                    }

                    if (status8 == "0") {
                        $("#ePuerta8").removeClass("pabierta");
                        $("#ePuerta8").addClass("pcerrada");
                    } else if (status8 == "1") {
                        $("#ePuerta8").removeClass("pcerrada");
                        $("#ePuerta8").addClass("pabierta");
                    } else {
                        $("#ePuerta8").removeClass("pabierta");
                        $("#ePuerta8").removeClass("pcerrada");
                    }
                } else if (i == 8) {
                    let status9 = locks[i]['status'];
                    let usuario9 = locks[i]['usuario'];
                    let puerta9 = locks[i]['puerta'];

                    if (status9 == 0) {
                        document.getElementById('ePuerta9').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status9 == 1) {
                        document.getElementById('ePuerta9').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status9 == 2) {
                        document.getElementById('ePuerta9').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta9').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario9 === "") {
                        document.getElementById('uPuerta9').textContent = "Sin Usuario";
                        //console.log(usuario5Def);

                    } else {
                        document.getElementById('uPuerta9').textContent = usuario9;
                    }

                    if (status9 == "0") {
                        $("#ePuerta9").removeClass("pabierta");
                        $("#ePuerta9").addClass("pcerrada");
                    } else if (status9 == "1") {
                        $("#ePuerta9").removeClass("pcerrada");
                        $("#ePuerta9").addClass("pabierta");
                    } else {
                        $("#ePuerta9").removeClass("pabierta");
                        $("#ePuerta9").removeClass("pcerrada");
                    }
                }

            }
        },
        error: function () {

            console.log("No se ha podido obtener la información");
        }
    })
}

