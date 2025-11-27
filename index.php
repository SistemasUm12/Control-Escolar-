<!DOCTYPE html>
<html lang="en">
      <link rel="manifest" href="manifest.json">
<?php

require("comunes/head.php");
require("conectar.php");
require("determinar_movimiento.php");
 ?>

<body>
 
<?php   require("comunes/nav.php"); ?>

    <!-- Header -->
    <header>
        <div align="center">
           <br><br><br><br>
    <form class="form-signin" action="index.php" method="POST">

		
		<div style="text-align:center;color:red;font-weight:900"> <?php

  
                        if(isset($_GET["error"]))
                              {
                            ?>
                            <div class="alert alert-danger">
                             <i class="glyphicon glyphicon-warning-sign"></i> &nbsp; <?php echo "No hay Alumno registrado con esa matrícula "; ?> !
                         </div>
                         <?php
                     }
                      
                     ?>

<?php

 
                        if(isset($movimiento) and ($movimiento==0))
                        {
                            ?>
                             <div style="color:black">
                             <?php echo "MATRÍCULA: ".$cedula; echo "<br>"; ?>
                              <?php  echo "NOMBRE y APELLIDOS: ".$row["nombre"];  echo " ";  echo $row["apellido"]; echo "<br>";  ?>
                                <?php  echo $row["licenciatura"]; echo "<br>"; ?>
                                <?php  echo "CORREO: ".$row["correo"];  ?>
                                <?php echo "<br>"; ?>
                         </div>
                          <?php echo "<br>"; ?>
                            
                         <?php
                     }
                      if(isset($movimiento) and ($movimiento==1))
                        {
                            ?>
                             <div  style="color:black">
                              <?php echo "MATRÍCULA: ".$cedula; echo "<br>"; ?>
                                 <?php  echo "NOMBRE y APELLIDOS: ".$row["nombre"];  echo " ";  echo $row["apellido"]; echo "<br>"; ?>
                                   <?php  echo $row["licenciatura"]; echo "<br>"; ?>
                                   <?php  echo "CORREO: ".$row["correo"];  ?>
                                  <?php echo "<br>"; ?>
                         </div>
                          <?php echo "<br>"; ?>
                           
                         <?php
                     }
                    
                       
                     ?>

                     </div>
                     <br>  
                     
      <h2 class="form-signin-heading" style="color:black">Escanea tu QR de Credencial</h2>
      <input type="text" class="form-control" name="cedula" maxlength="12" onkeypress="return isNumberKey(event)" placeholder="Matrícula" required="" autofocus="" />  
      
    </form>
  </div>
                    
    </header>




  <?php   require("comunes/scripts.php"); ?>
    <?php  ?>
<script type="text/javascript">
      <!--
      function isNumberKey(evt)
      {
         var charCode = (evt.which) ? evt.which : event.keyCode
         if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;

         return true;
      }
      //-->
</script>
<script>
    
    let tiempo_recarga_ms = 8000; 

    const url_destino = 'index.php'; 
  
    setTimeout(function() {
       
        window.location.href = url_destino; 
    }, tiempo_recarga_ms);
     if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('service-worker.js')
                .then(() => console.log('Service Worker registrado exitosamente'))
                .catch(err => console.warn('Service Worker no registrado:', err));
        }
</script>
</body>

</html>
