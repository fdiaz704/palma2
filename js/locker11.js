function locker11(){
    $.ajax({
        url:'locker11.php',
        success: function(response)
        {
            //console.log(response);
            let lock11 =JSON.parse(response); 
            console.log(lock11);
            //console.log(lock11[0]['status']);
            //console.log(lock11[0]['usuario']);
            //console.log(lock11[0]['puerta']);
            let status11= lock11[0]['status'];
            let usuario11 = lock11[0]['usuario'];
            let puerta11 = lock11[0]['puerta'];
            console.log(status11);
          //  let status11Def="";
            if(status11 == 0){
                document.getElementById('ePuerta11').textContent="Disponible";
                //console.log("aqui es 0");
            } else if(status11 == 1){
                document.getElementById('ePuerta11').textContent="Reservado";
                //console.log("aqui es 1");
            } else if(status11 == 2){
                document.getElementById('ePuerta11').textContent="Ocupado";
                //console.log("aqui es 2");
            } else {
                document.getElementById('ePuerta11').textContent="Sin definir";
                //console.log("aqui es otra cosa");
            }
           // console.log(status11Def);

            if(usuario11===""){
                document.getElementById('uPuerta11').textContent="Sin Usuario";
                //console.log(usuario11Def);

            } else{
                document.getElementById('uPuerta11').textContent=usuario11;
            }

           
            if(puerta11=="0"){
                $("puerta11").removeClass("pabierta");
                $("#puerta11").addClass("pcerrada");
            }else if(puerta11=="1"){
                $("puerta11").removeClass("pcerrada");
                $("#puerta11").addClass("pabierta");
            }else {
                $("puerta11").removeClass("pabierta");
                $("puerta11").removeClass("pcerrada");
            }
            
            
           
           
            
        
           
        
       


        
        }, 
        error: function() {

            console.log("No se ha podido obtener la información");
        }
    })
}

