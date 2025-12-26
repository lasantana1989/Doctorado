<?php include 'Includes/header.php' ?>

<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">
                            <div class="card-header">
                                <h3 class="text-center font-weight-light my-4"><?php echo $titulo; ?></h3>
                                <?php if (isset($errores)) {?>
                                    <div class="alert alert-danger">
                                        <?php echo $errores; ?>
                                    </div>                                                                                
                                <?php } ?>
                            </div>
                            <div class="card-body">
                                <?php echo form_open('/SeguridadUsuarioController/entrarUsuario');?>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="usuario" type="text" name="usuario" placeholder="Nombre de usuario" required/>
                                        <label for="usuario">Nombre de usuario</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="password" type="password" name="password" placeholder="Contraseña" required />
                                        <label for="password">Contraseña</label>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" id="inputRememberPassword" type="checkbox" value="" />
                                        <label class="form-check-label" for="inputRememberPassword">Recordar contraseña</label>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                        <a class="small" href="password.html">Olvidaste la contraseña?</a>
                                        <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Aceptar">
                                    </div>
                                </form>
                            </div>
                            <div class="card-footer text-center py-3">
                                <div class="small"><a href="<?php echo base_url();?>/Registrar">Crear una nueva cuenta</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
<?php include 'Includes/footer.php' ?>