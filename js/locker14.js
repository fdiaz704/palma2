function locker12(){
    $.ajax({
        url:'locker14.php',
        success: function(response)
        {
            //console.log(response);
            let lock12 =JSON.parse(response); 
            console.log(lock12);
            //console.log(lock12[0]['status']);
            //console.log(lock12[0]['usuario']);
            //console.log(lock12[0]['puerta']);
            let status12= lock12[0]['status'];
            let usuario12 = lock12[0]['usuario'];
            let puerta12 = lock12[0]['puerta'];
            console.log(status12);
          //  let status12Def="";
            if(status12 == 0){
                document.getElementById('ePuerta12').textContent="Disponible";
                //console.log("aqui es 0");
            } else if(status12 == 1){
                document.getElementById('ePuerta12').textContent="Reservado";
                //console.log("aqui es 1");
            } else if(status12 == 2){
                document.getElementById('ePuerta12').textContent="Ocupado";
                //console.log("aqui es 2");
            } else {
                document.getElementById('ePuerta12').textContent="Sin definir";
                //console.log("aqui es otra cosa");
            }
           // console.log(status12Def);

            if(usuario12===""){
                document.getElementById('uPuerta12').textContent="Sin Usuario";
                //console.log(usuario12Def);

            } else{
                document.getElementById('uPuerta12').textContent=usuario12;
            }

           
            if(puerta12=="0"){
                $("puerta12").removeClass("pabierta");
                $("#puerta12").addClass("pcerrada");
            }else if(puerta12=="1"){
                $("puerta12").removeClass("pcerrada");
                $("#puerta12").addClass("pabierta");
            }else {
                $("puerta12").removeClass("pabierta");
                $("puerta12").removeClass("pcerrada");
            }
            
            
           
           
            
        
           
        
       


        
        }, 
        error: function() {

            console.log("No se ha podido obtener la información");
        }
    })
}

