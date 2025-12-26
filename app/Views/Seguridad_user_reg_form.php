<?php include 'Includes/header.php' ?>
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">
                            <div class="card-header">
                                <h3 class="text-center font-weight-light my-4"><?php echo $titulo; ?></h3>
                                <?php if (isset($errores)) { ?>
                                    <div class="alert alert-danger">
                                        <?php
                                        foreach ($errores as $error) {
                                            echo $error . '<br />';
                                        }
                                        ?>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="card-body">
                                <?php echo form_open('/SeguridadUsuarioController/registrarUsuario'); ?>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3 mb-md-0">
                                            <input class="form-control" id="nombre" type="text" name="nombre" value="<?php echo set_value('nombre') ?>" placeholder="Nombre y apellidos" required autofocus />
                                            <label for="nombre">Nombre y apellidos</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input class="form-control" id="usuario" name="usuario" type="text" value="<?php echo set_value('usuario') ?>" placeholder="Usuario" required/>
                                            <label for="usuario">Usuario</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="email" type="email" name="email" value="<?php echo set_value('email') ?>" placeholder="name@example.com" required />
                                    <label for="email">Email </label>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3 mb-md-0">
                                            <input class="form-control" id="pais" type="text" name="pais" value="<?php echo set_value('pais') ?>" placeholder="País" required  />
                                            <label for="pais">País</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input class="form-control" id="institucion" name="institucion" type="text" value="<?php echo set_value('institucion') ?>" placeholder="institucion" required/>
                                            <label for="institucion">Institución</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3 mb-md-0">
                                            <input class="form-control" id="password" type="password" name="password" value="<?php echo set_value('password') ?>" placeholder="Entra la contraseña" required/>
                                            <label for="password">Contraseña</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3 mb-md-0">
                                            <input class="form-control" id="repassword" type="password" name="repassword" value="<?php echo set_value('repassword') ?>" placeholder="Confirme la contraseña" required/>
                                            <label for="repassword">Confirmar contraseña</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 mb-0">
                                    <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Aceptar">
                                </div>
                                </form>
                            </div>
                            <div class="card-footer text-center py-3">
                                <div class="small"><a href="<?php echo base_url(); ?>/Login">Entrar</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include 'Includes/footer.php' ?>