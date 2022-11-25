function locker10(){
    $.ajax({
        url:'locker10.php',
        success: function(response)
        {
            //console.log(response);
            let lock10 =JSON.parse(response); 
            console.log(lock10);
            //console.log(lock10[0]['status']);
            //console.log(lock10[0]['usuario']);
            //console.log(lock10[0]['puerta']);
            let status10= lock10[0]['status'];
            let usuario10 = lock10[0]['usuario'];
            let puerta10 = lock10[0]['puerta'];
            console.log(status10);
          //  let status10Def="";
            if(status10 == 0){
                document.getElementById('ePuerta10').textContent="Disponible";
                //console.log("aqui es 0");
            } else if(status10 == 1){
                document.getElementById('ePuerta10').textContent="Reservado";
                //console.log("aqui es 1");
            } else if(status10 == 2){
                document.getElementById('ePuerta10').textContent="Ocupado";
                //console.log("aqui es 2");
            } else {
                document.getElementById('ePuerta10').textContent="Sin definir";
                //console.log("aqui es otra cosa");
            }
           // console.log(status10Def);

            if(usuario10===""){
                document.getElementById('uPuerta10').textContent="Sin Usuario";
                //console.log(usuario10Def);

            } else{
                document.getElementById('uPuerta10').textContent=usuario10;
            }

           
            if(puerta10=="0"){
                $("puerta10").removeClass("pabierta");
                $("#puerta10").addClass("pcerrada");
            }else if(puerta10=="1"){
                $("puerta10").removeClass("pcerrada");
                $("#puerta10").addClass("pabierta");
            }else {
                $("puerta10").removeClass("pabierta");
                $("puerta10").removeClass("pcerrada");
            }
            
            
           
           
            
        
           
        
       


        
        }, 
        error: function() {

            console.log("No se ha podido obtener la información");
        }
    })
}

