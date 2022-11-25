function locker6(){
    $.ajax({
        url:'locker6.php',
        success: function(response)
        {
            //console.log(response);
            let lock6 =JSON.parse(response); 
            console.log(lock6);
            //console.log(lock6[0]['status']);
            //console.log(lock6[0]['usuario']);
            //console.log(lock6[0]['puerta']);
            let status6= lock6[0]['status'];
            let usuario6 = lock6[0]['usuario'];
            let puerta6 = lock6[0]['puerta'];
            console.log(status6);
          //  let status6Def="";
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
           // console.log(status6Def);

            if(usuario6===""){
                document.getElementById('uPuerta6').textContent="Sin Usuario";
                //console.log(usuario6Def);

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
            
            
           
           
            
        
           
        
       


        
        }, 
        error: function() {

            console.log("No se ha podido obtener la información");
        }
    })
}

