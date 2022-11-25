function locker9(){
    $.ajax({
        url:'locker9.php',
        success: function(response)
        {
            //console.log(response);
            let lock9 =JSON.parse(response); 
            //console.log(lock9);
            //console.log(lock9[0]['status']);
            //console.log(lock9[0]['usuario']);
            //console.log(lock9[0]['puerta']);
            let status9= lock9[0]['status'];
            let usuario9 = lock9[0]['usuario'];
            let puerta9 = lock9[0]['puerta'];
            console.log(status9);
            let status9Def="";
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
           // console.log(status9Def);

            if(usuario9===""){
                document.getElementById('uPuerta9').textContent="Sin Usuario";
                //console.log(usuario9Def);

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
            
            
           
           
            
        
           
        
       


        
        }, 
        error: function() {

            console.log("No se ha podido obtener la información");
        }
    })
}

