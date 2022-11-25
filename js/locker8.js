function locker8(){
    $.ajax({
        url:'locker8.php',
        success: function(response)
        {
            //console.log(response);
            let lock8 =JSON.parse(response); 
            console.log(lock8);
            //console.log(lock8[0]['status']);
            //console.log(lock8[0]['usuario']);
            //console.log(lock8[0]['puerta']);
            let status8= lock8[0]['status'];
            let usuario8 = lock8[0]['usuario'];
            let puerta8 = lock8[0]['puerta'];
            console.log(status8);
          //  let status8Def="";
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
           // console.log(status8Def);

            if(usuario8===""){
                document.getElementById('uPuerta8').textContent="Sin Usuario";
                //console.log(usuario8Def);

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
            
            
           
           
            
        
           
        
       


        
        }, 
        error: function() {

            console.log("No se ha podido obtener la información");
        }
    })
}

