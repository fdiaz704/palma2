function lockers(){
    $.ajax({
        url:'lockers.php',
        success: function(response)
        {
            console.log(response);
            let locks =JSON.parse(response); 
            console.log(locks);
            let x = Object.keys(locks).length;
            console.log(x);
            //console.log(lock5[0]['status']);
            //console.log(lock5[0]['usuario']);
            //console.log(lock5[0]['puerta']);
           for(i=0; i<=x-1; i++){
            if (i==1){
                let status2= locks[i]['status']; 
                let usuario2 =  locks[i]['usuario'];
                let puerta2 = locks[i]['puerta'];

                if(status2 == 0){
                    document.getElementById('ePuerta2').textContent="Disponible";
                    //console.log("aqui es 0");
                } else if(status2 == 1){
                    document.getElementById('ePuerta2').textContent="Reservado";
                    //console.log("aqui es 1");
                } else if(status2 == 2){
                    document.getElementById('ePuerta2').textContent="Ocupado";
                    //console.log("aqui es 2");
                } else {
                    document.getElementById('ePuerta2').textContent="Sin definir";
                    //console.log("aqui es otra cosa");
                }
                if(usuario2===""){
                    document.getElementById('uPuerta2').textContent="Sin Usuario";
                    //console.log(usuario5Def);
    
                } else{
                    document.getElementById('uPuerta2').textContent=usuario2;
                }

                if(puerta2=="0"){
                    $("puerta2").removeClass("pabierta");
                    $("#puerta2").addClass("pcerrada");
                }else if(puerta2=="1"){
                    $("puerta2").removeClass("pcerrada");
                    $("#puerta2").addClass("pabierta");
                }else {
                    $("puerta2").removeClass("pabierta");
                    $("puerta2").removeClass("pcerrada");
                }
            }else if(i==2){
                let status3= locks[i]['status']; 
                let usuario3 =  locks[i]['usuario'];
                let puerta3 = locks[i]['puerta'];

                if(status3 == 0){
                    document.getElementById('ePuerta3').textContent="Disponible";
                    //console.log("aqui es 0");
                } else if(status3 == 1){
                    document.getElementById('ePuerta3').textContent="Reservado";
                    //console.log("aqui es 1");
                } else if(status3 == 2){
                    document.getElementById('ePuerta3').textContent="Ocupado";
                    //console.log("aqui es 2");
                } else {
                    document.getElementById('ePuerta3').textContent="Sin definir";
                    //console.log("aqui es otra cosa");
                }
                if(usuario3===""){
                    document.getElementById('uPuerta3').textContent="Sin Usuario";
                    //console.log(usuario5Def);
    
                } else{
                    document.getElementById('uPuerta3').textContent=usuario3;
                }

                if(puerta3=="0"){
                    $("puerta3").removeClass("pabierta");
                    $("#puerta3").addClass("pcerrada");
                }else if(puerta3=="1"){
                    $("puerta3").removeClass("pcerrada");
                    $("#puerta3").addClass("pabierta");
                }else {
                    $("puerta3").removeClass("pabierta");
                    $("puerta3").removeClass("pcerrada");
                }
            } else if(i==3){
                let status4= locks[i]['status']; 
                let usuario4 =  locks[i]['usuario'];
                let puerta4 = locks[i]['puerta'];

                if(status4 == 0){
                    document.getElementById('ePuerta4').textContent="Disponible";
                    //console.log("aqui es 0");
                } else if(status4 == 1){
                    document.getElementById('ePuerta4').textContent="Reservado";
                    //console.log("aqui es 1");
                } else if(status4 == 2){
                    document.getElementById('ePuerta4').textContent="Ocupado";
                    //console.log("aqui es 2");
                } else {
                    document.getElementById('ePuerta4').textContent="Sin definir";
                    //console.log("aqui es otra cosa");
                }
                if(usuario4===""){
                    document.getElementById('uPuerta4').textContent="Sin Usuario";
                    //console.log(usuario5Def);
    
                } else{
                    document.getElementById('uPuerta4').textContent=usuario4;
                }

                if(puerta4=="0"){
                    $("puerta4").removeClass("pabierta");
                    $("#puerta4").addClass("pcerrada");
                }else if(puerta4=="1"){
                    $("puerta4").removeClass("pcerrada");
                    $("#puerta4").addClass("pabierta");
                }else {
                    $("puerta4").removeClass("pabierta");
                    $("puerta4").removeClass("pcerrada");
                }
            }else if(i==4){
                let status5= locks[i]['status']; 
                let usuario5 =  locks[i]['usuario'];
                let puerta5 = locks[i]['puerta'];

                if(status5 == 0){
                    document.getElementById('ePuerta5').textContent="Disponible";
                    //console.log("aqui es 0");
                } else if(status5 == 1){
                    document.getElementById('ePuerta5').textContent="Reservado";
                    //console.log("aqui es 1");
                } else if(status5 == 2){
                    document.getElementById('ePuerta5').textContent="Ocupado";
                    //console.log("aqui es 2");
                } else {
                    document.getElementById('ePuerta5').textContent="Sin definir";
                    //console.log("aqui es otra cosa");
                }
                if(usuario5===""){
                    document.getElementById('uPuerta5').textContent="Sin Usuario";
                    //console.log(usuario5Def);
    
                } else{
                    document.getElementById('uPuerta5').textContent=usuario5;
                }

                if(puerta5=="0"){
                    $("puerta5").removeClass("pabierta");
                    $("#puerta5").addClass("pcerrada");
                }else if(puerta5=="1"){
                    $("puerta5").removeClass("pcerrada");
                    $("#puerta5").addClass("pabierta");
                }else {
                    $("puerta5").removeClass("pabierta");
                    $("puerta5").removeClass("pcerrada");
                }
            }else if(i==5){
                let status6= locks[i]['status']; 
                let usuario6 =  locks[i]['usuario'];
                let puerta6 = locks[i]['puerta'];

                if(status6 == 0){
                    document.getElementById('ePuerta6').textContent="Disponible";
                    //console.log("aqui es 0");
                } else if(status6 == 1){
                    document.getElementById('ePuerta6').textContent="Reservado";
                    //console.log("aqui es 1");
                } else if(status6 == 2){
                    document.getElementById('ePuerta6').textContent="Ocupado";
                    //console.log("aqui es 2");
                } else {
                    document.getElementById('ePuerta6').textContent="Sin definir";
                    //console.log("aqui es otra cosa");
                }
                if(usuario6===""){
                    document.getElementById('uPuerta6').textContent="Sin Usuario";
                    //console.log(usuario5Def);
    
                } else{
                    document.getElementById('uPuerta6').textContent=usuario6;
                }

                if(puerta6=="0"){
                    $("puerta6").removeClass("pabierta");
                    $("#puerta6").addClass("pcerrada");
                }else if(puerta6=="1"){
                    $("puerta6").removeClass("pcerrada");
                    $("#puerta6").addClass("pabierta");
                }else {
                    $("puerta6").removeClass("pabierta");
                    $("puerta6").removeClass("pcerrada");
                }
            }else if(i==6){
                let status7= locks[i]['status']; 
                let usuario7 =  locks[i]['usuario'];
                let puerta7 = locks[i]['puerta'];

                if(status7 == 0){
                    document.getElementById('ePuerta7').textContent="Disponible";
                    //console.log("aqui es 0");
                } else if(status7 == 1){
                    document.getElementById('ePuerta7').textContent="Reservado";
                    //console.log("aqui es 1");
                } else if(status7 == 2){
                    document.getElementById('ePuerta7').textContent="Ocupado";
                    //console.log("aqui es 2");
                } else {
                    document.getElementById('ePuerta7').textContent="Sin definir";
                    //console.log("aqui es otra cosa");
                }
                if(usuario7===""){
                    document.getElementById('uPuerta7').textContent="Sin Usuario";
                    //console.log(usuario5Def);
    
                } else{
                    document.getElementById('uPuerta7').textContent=usuario7;
                }

                if(puerta7=="0"){
                    $("puerta7").removeClass("pabierta");
                    $("#puerta7").addClass("pcerrada");
                }else if(puerta7=="1"){
                    $("puerta7").removeClass("pcerrada");
                    $("#puerta7").addClass("pabierta");
                }else {
                    $("puerta7").removeClass("pabierta");
                    $("puerta7").removeClass("pcerrada");
                }
            }else if(i==7){
                let status8= locks[i]['status']; 
                let usuario8 =  locks[i]['usuario'];
                let puerta8 = locks[i]['puerta'];

                if(status8 == 0){
                    document.getElementById('ePuerta8').textContent="Disponible";
                    //console.log("aqui es 0");
                } else if(status8 == 1){
                    document.getElementById('ePuerta8').textContent="Reservado";
                    //console.log("aqui es 1");
                } else if(status8 == 2){
                    document.getElementById('ePuerta8').textContent="Ocupado";
                    //console.log("aqui es 2");
                } else {
                    document.getElementById('ePuerta8').textContent="Sin definir";
                    //console.log("aqui es otra cosa");
                }
                if(usuario8===""){
                    document.getElementById('uPuerta8').textContent="Sin Usuario";
                    //console.log(usuario5Def);
    
                } else{
                    document.getElementById('uPuerta8').textContent=usuario8;
                }

                if(puerta8=="0"){
                    $("puerta8").removeClass("pabierta");
                    $("#puerta8").addClass("pcerrada");
                }else if(puerta8=="1"){
                    $("puerta8").removeClass("pcerrada");
                    $("#puerta8").addClass("pabierta");
                }else {
                    $("puerta8").removeClass("pabierta");
                    $("puerta8").removeClass("pcerrada");
                }
            }else if(i==8){
                let status9= locks[i]['status']; 
                let usuario9 =  locks[i]['usuario'];
                let puerta9 = locks[i]['puerta'];

                if(status9 == 0){
                    document.getElementById('ePuerta9').textContent="Disponible";
                    //console.log("aqui es 0");
                } else if(status9 == 1){
                    document.getElementById('ePuerta9').textContent="Reservado";
                    //console.log("aqui es 1");
                } else if(status9 == 2){
                    document.getElementById('ePuerta9').textContent="Ocupado";
                    //console.log("aqui es 2");
                } else {
                    document.getElementById('ePuerta9').textContent="Sin definir";
                    //console.log("aqui es otra cosa");
                }
                if(usuario9===""){
                    document.getElementById('uPuerta9').textContent="Sin Usuario";
                    //console.log(usuario5Def);
    
                } else{
                    document.getElementById('uPuerta9').textContent=usuario9;
                }

                if(puerta9=="0"){
                    $("puerta9").removeClass("pabierta");
                    $("#puerta9").addClass("pcerrada");
                }else if(puerta9=="1"){
                    $("puerta9").removeClass("pcerrada");
                    $("#puerta9").addClass("pabierta");
                }else {
                    $("puerta9").removeClass("pabierta");
                    $("puerta9").removeClass("pcerrada");
                }
            }
        /*   let status2= locks[i]['status']; 
           let usuario2 =  locks[i]['usuario'];
           let puerta2 = locks[i]['puerta'];

           if(statusi == 0){
            document.getElementById('ePuertai').textContent="Disponible";
            //console.log("aqui es 0");
        } else if(statusi == 1){
            document.getElementById('ePuertai').textContent="Reservado";
            //console.log("aqui es 1");
        } else if(statusi == 2){
            document.getElementById('ePuertai').textContent="Ocupado";
            //console.log("aqui es 2");
        } else {
            document.getElementById('ePuertai').textContent="Sin definir";
            //console.log("aqui es otra cosa");
        }*/

           //console.log(statusi);
           //console.log(statusi);
           //console.log(usuarioi);
           //console.log(puertai);
           }
            /* let status5= lock5[0]['status'];
            let usuario5 = lock5[0]['usuario'];
            let puerta5 = lock5[0]['puerta'];
            console.log(status5);
          //  let status5Def="";
            if(status5 == 0){
                document.getElementById('ePuerta5').textContent="Disponible";
                //console.log("aqui es 0");
            } else if(status5 == 1){
                document.getElementById('ePuerta5').textContent="Reservado";
                //console.log("aqui es 1");
            } else if(status5 == 2){
                document.getElementById('ePuerta5').textContent="Ocupado";
                //console.log("aqui es 2");
            } else {
                document.getElementById('ePuerta5').textContent="Sin definir";
                //console.log("aqui es otra cosa");
            }
           // console.log(status5Def);

            if(usuario5===""){
                document.getElementById('uPuerta5').textContent="Sin Usuario";
                //console.log(usuario5Def);

            } else{
                document.getElementById('uPuerta5').textContent=usuario5;
            }

           
            if(puerta5=="0"){
                $("puerta5").removeClass("pabierta");
                $("#puerta5").addClass("pcerrada");
            }else if(puerta5=="1"){
                $("puerta5").removeClass("pcerrada");
                $("#puerta5").addClass("pabierta");
            }else {
                $("puerta5").removeClass("pabierta");
                $("puerta5").removeClass("pcerrada");
            }
            
            */
           
           
            
        
           
        
       


        
        }, 
        error: function() {

            console.log("No se ha podido obtener la información");
        }
    })
}

