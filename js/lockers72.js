function lockers() {
    $.ajax({
        url: 'lockers72.php',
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
                    let status1 = locks[i]['status'];
                    let usuario1 = locks[i]['usuario'];
                    let puerta1 = locks[i]['puerta'];

                    if (status1 == 0) {
                        document.getElementById('ePuerta1').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status1 == 1) {
                        document.getElementById('ePuerta1').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status1 == 2) {
                        document.getElementById('ePuerta1').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta1').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario1 === "") {
                        document.getElementById('uPuerta1').textContent = "Sin Usuario";
                        //console.log(usuario4Def);

                    } else {
                        document.getElementById('uPuerta1').textContent = usuario1;
                    }

                    if (status1 == "0") {
                        if($("#ePuerta1").hasClass("pcerrada")){
                           // alert("Hola");
                            $("#ePuerta1").removeClass("pcerrada");
                            $("#ePuerta1").addClass("pabierta");
                        }else if($("#ePuerta1").hasClass("pabierta")){
                            
                            $("#ePuerta1").removeClass("pabierta");
                            $("#ePuerta1").addClass("pcerrada");
                        }
                        $("#ePuerta1").removeClass("pabierta");
                        $("#ePuerta1").addClass("pcerrada");
                    } else if (status1 == "1") {
                        $("#ePuerta1").removeClass("pcerrada");
                        $("#ePuerta1").addClass("pabierta");
                    } else {
                        $("#ePuerta1").removeClass("pabierta");
                        $("#ePuerta1").removeClass("pcerrada");
                        $("#ePuerta1").addClass("preservada");
                    }
                } else if (i == 2) {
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
                        //console.log(usuario4Def);

                    } else {
                        document.getElementById('uPuerta2').textContent = usuario2;
                    }

                    if (status2 == "0") {
                        $("#ePuerta2").removeClass("pabierta");
                        $("#ePuerta2").addClass("pcerrada");
                    } else if (status2 == "1") {
                        $("#ePuerta2").removeClass("pcerrada");
                        $("#ePuerta2").addClass("pabierta");
                    } else {
                        $("#ePuerta2").removeClass("pabierta");
                        $("#ePuerta2").removeClass("pcerrada");
                    }
                } else if (i == 3) {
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
                        //console.log(usuario4Def);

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
                } else if (i == 4) {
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
                        //console.log(usuario4Def);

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
                } else if (i == 5) {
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
                        //console.log(usuario4Def);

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
                } else if (i == 6) {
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
                        //console.log(usuario4Def);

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
                } else if (i == 7) {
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
                        //console.log(usuario4Def);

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
                } else if (i == 8) {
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
                        //console.log(usuario4Def);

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
                } else if (i == 9) {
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
                        //console.log(usuario4Def);

                    } else {
                        document.getElementById('uPuerta9').textContent = usuario8;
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
                } else if (i == 10) {
                    let status10 = locks[i]['status'];
                    let usuario10 = locks[i]['usuario'];
                    let puerta10 = locks[i]['puerta'];

                    if (status10 == 0) {
                        document.getElementById('ePuerta10').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status10 == 1) {
                        document.getElementById('ePuerta10').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status10 == 2) {
                        document.getElementById('ePuerta10').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta10').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario10 === "") {
                        document.getElementById('uPuerta10').textContent = "Sin Usuario";
                        //console.log(usuario4Def);

                    } else {
                        document.getElementById('uPuerta10').textContent = usuario8;
                    }

                    if (status10 == "0") {
                        $("#ePuerta10").removeClass("pabierta");
                        $("#ePuerta10").addClass("pcerrada");
                    } else if (status10 == "1") {
                        $("#ePuerta10").removeClass("pcerrada");
                        $("#ePuerta10").addClass("pabierta");
                    } else {
                        $("#ePuerta10").removeClass("pabierta");
                        $("#ePuerta10").removeClass("pcerrada");
                    }
                } else if (i == 11) {
                    let status11 = locks[i]['status'];
                    let usuario11 = locks[i]['usuario'];
                    let puerta11 = locks[i]['puerta'];

                    if (status11 == 0) {
                        document.getElementById('ePuerta11').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status11 == 1) {
                        document.getElementById('ePuerta11').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status11 == 2) {
                        document.getElementById('ePuerta11').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta11').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario11 === "") {
                        document.getElementById('uPuerta11').textContent = "Sin Usuario";
                        //console.log(usuario4Def);

                    } else {
                        document.getElementById('uPuerta11').textContent = usuario8;
                    }

                    if (status11 == "0") {
                        $("#ePuerta11").removeClass("pabierta");
                        $("#ePuerta11").addClass("pcerrada");
                    } else if (status11 == "1") {
                        $("#ePuerta11").removeClass("pcerrada");
                        $("#ePuerta11").addClass("pabierta");
                    } else {
                        $("#ePuerta11").removeClass("pabierta");
                        $("#ePuerta11").removeClass("pcerrada");
                    }
                } else if (i == 12) {
                    let status12 = locks[i]['status'];
                    let usuario12 = locks[i]['usuario'];
                    let puerta12 = locks[i]['puerta'];

                    if (status12 == 0) {
                        document.getElementById('ePuerta12').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status12 == 1) {
                        document.getElementById('ePuerta12').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status12 == 2) {
                        document.getElementById('ePuerta12').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta12').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario12 === "") {
                        document.getElementById('uPuerta12').textContent = "Sin Usuario";
                        //console.log(usuario4Def);

                    } else {
                        document.getElementById('uPuerta12').textContent = usuario8;
                    }

                    if (status12 == "0") {
                        $("#ePuerta12").removeClass("pabierta");
                        $("#ePuerta12").addClass("pcerrada");
                    } else if (status12 == "1") {
                        $("#ePuerta12").removeClass("pcerrada");
                        $("#ePuerta12").addClass("pabierta");
                    } else {
                        $("#ePuerta12").removeClass("pabierta");
                        $("#ePuerta12").removeClass("pcerrada");
                    }
                } else if (i == 13) {
                    let status13 = locks[i]['status'];
                    let usuario13 = locks[i]['usuario'];
                    let puerta13 = locks[i]['puerta'];

                    if (status13 == 0) {
                        document.getElementById('ePuerta13').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status13 == 1) {
                        document.getElementById('ePuerta13').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status13 == 2) {
                        document.getElementById('ePuerta13').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta13').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario13 === "") {
                        document.getElementById('uPuerta13').textContent = "Sin Usuario";
                        //console.log(usuario4Def);

                    } else {
                        document.getElementById('uPuerta13').textContent = usuario8;
                    }

                    if (status13 == "0") {
                        $("#ePuerta13").removeClass("pabierta");
                        $("#ePuerta13").addClass("pcerrada");
                    } else if (status13 == "1") {
                        $("#ePuerta13").removeClass("pcerrada");
                        $("#ePuerta13").addClass("pabierta");
                    } else {
                        $("#ePuerta13").removeClass("pabierta");
                        $("#ePuerta13").removeClass("pcerrada");
                    }
                } else if (i == 14) {
                    let status14 = locks[i]['status'];
                    let usuario14 = locks[i]['usuario'];
                    let puerta14 = locks[i]['puerta'];

                    if (status14 == 0) {
                        document.getElementById('ePuerta14').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status14 == 1) {
                        document.getElementById('ePuerta14').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status14 == 2) {
                        document.getElementById('ePuerta14').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta14').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario14 === "") {
                        document.getElementById('uPuerta14').textContent = "Sin Usuario";
                        //console.log(usuario4Def);

                    } else {
                        document.getElementById('uPuerta14').textContent = usuario8;
                    }

                    if (status14 == "0") {
                        $("#ePuerta14").removeClass("pabierta");
                        $("#ePuerta14").addClass("pcerrada");
                    } else if (status14 == "1") {
                        $("#ePuerta14").removeClass("pcerrada");
                        $("#ePuerta14").addClass("pabierta");
                    } else {
                        $("#ePuerta14").removeClass("pabierta");
                        $("#ePuerta14").removeClass("pcerrada");
                    }
                } else if (i == 15) {
                    let status15 = locks[i]['status'];
                    let usuario15 = locks[i]['usuario'];
                    let puerta15 = locks[i]['puerta'];

                    if (status15 == 0) {
                        document.getElementById('ePuerta15').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status15 == 1) {
                        document.getElementById('ePuerta15').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status15 == 2) {
                        document.getElementById('ePuerta15').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta15').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario15 === "") {
                        document.getElementById('uPuerta15').textContent = "Sin Usuario";
                        //console.log(usuario4Def);

                    } else {
                        document.getElementById('uPuerta15').textContent = usuario8;
                    }

                    if (status15 == "0") {
                        $("#ePuerta15").removeClass("pabierta");
                        $("#ePuerta15").addClass("pcerrada");
                    } else if (status15 == "1") {
                        $("#ePuerta15").removeClass("pcerrada");
                        $("#ePuerta15").addClass("pabierta");
                    } else {
                        $("#ePuerta15").removeClass("pabierta");
                        $("#ePuerta15").removeClass("pcerrada");
                    }
                } else if (i == 16) {
                    let status16 = locks[i]['status'];
                    let usuario16 = locks[i]['usuario'];
                    let puerta16 = locks[i]['puerta'];

                    if (status16 == 0) {
                        document.getElementById('ePuerta16').textContent = "Disponible";
                        //console.log("aqui es 0");
                    } else if (status16 == 1) {
                        document.getElementById('ePuerta16').textContent = "Reservado";
                        //console.log("aqui es 1");
                    } else if (status16 == 2) {
                        document.getElementById('ePuerta16').textContent = "Ocupado";
                        //console.log("aqui es 2");
                    } else {
                        document.getElementById('ePuerta16').textContent = "Sin definir";
                        //console.log("aqui es otra cosa");
                    }
                    if (usuario16 === "") {
                        document.getElementById('uPuerta16').textContent = "Sin Usuario";
                        //console.log(usuario4Def);

                    } else {
                        document.getElementById('uPuerta16').textContent = usuario8;
                    }

                    if (status16 == "0") {
                        $("#ePuerta16").removeClass("pabierta");
                        $("#ePuerta16").addClass("pcerrada");
                    } else if (status16 == "1") {
                        $("#ePuerta16").removeClass("pcerrada");
                        $("#ePuerta16").addClass("pabierta");
                    } else {
                        $("#ePuerta16").removeClass("pabierta");
                        $("#ePuerta16").removeClass("pcerrada");
                    }
                }

            }
        },
        error: function () {

            console.log("No se ha podido obtener la información");
        }
    })
}

