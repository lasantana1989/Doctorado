<?php include 'Includes/header.php' ?>



        <style>
      .divider:after,
.divider:before {
content: "";
flex: 1;
height: 1px;
background: #eee;
}
.h-custom {
height: calc(100% - 73px);
}
@media (max-width: 450px) {
.h-custom {
height: 100%;
}
}
    </style>
        <section class="vh-100">
  <div class="container-fluid h-custom">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-md-9 col-lg-6 col-xl-5">
        <img src="<?php echo base_url();?>/public/img/login.PNG"
          class="img-fluid" alt="Sample image">
      </div>
      <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
        <form>
        
          <div class="divider d-flex align-items-center my-4">
          <p class="text-lg mb-0 mr-4"><h2>Accede al area de gestión de doctorandos<span class="text-sky-500"> <br>Dirección General de Educación<br>La Habana</h2></span></p>
          </div>
                                <?php if (isset($errores)) {?>
                                    <div class="alert alert-danger">
                                        <?php echo $errores; ?>
                                    </div>                                                                                
                                <?php } ?>

                                <div">
                                <?php echo form_open('/SeguridadUsuarioController/entrarUsuario');?>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="usuario" type="text" name="usuario" placeholder="Nombre de usuario" required/>
                                        <label for="usuario">Nombre de usuario</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="password" type="password" name="password" placeholder="Contraseña" required />
                                        <label for="password">Contraseña</label>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                    <div>
                                <div class="small"><a href="<?php echo base_url();?>/Registrar">Crear una nueva cuenta</a></div>
                            </div>
                                        <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Aceptar">
                                    </div>
                                </form>
                            </div>
                            

        
      </div>
    </div>
  </div>
  <div
    

<?php include 'Includes/footer.php' ?>