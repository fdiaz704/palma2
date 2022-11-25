function locker5(){
    $.ajax({
        url:'locker5.php',
        success: function(response)
        {
            //console.log(response);
            let lock5 =JSON.parse(response); 
            console.log(lock5);
            //console.log(lock5[0]['status']);
            //console.log(lock5[0]['usuario']);
            //console.log(lock5[0]['puerta']);
            let status5= lock5[0]['status'];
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
            
            
           
           
            
        
           
        
       


        
        }, 
        error: function() {

            console.log("No se ha podido obtener la información");
        }
    })
}

