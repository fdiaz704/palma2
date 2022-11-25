function locker7(){
    $.ajax({
        url:'locker7.php',
        success: function(response)
        {
            //console.log(response);
            let lock7 =JSON.parse(response); 
            console.log(lock7);
            //console.log(lock7[0]['status']);
            //console.log(lock7[0]['usuario']);
            //console.log(lock7[0]['puerta']);
            let status7= lock7[0]['status'];
            let usuario7 = lock7[0]['usuario'];
            let puerta7 = lock7[0]['puerta'];
            console.log(status7);
          //  let status7Def="";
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
           // console.log(status7Def);

            if(usuario7===""){
                document.getElementById('uPuerta7').textContent="Sin Usuario";
                //console.log(usuario7Def);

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
            
            
           
           
            
        
           
        
       


        
        }, 
        error: function() {

            console.log("No se ha podido obtener la información");
        }
    })
}

