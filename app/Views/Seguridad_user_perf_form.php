<?php
include 'Includes/header.php';
include 'Includes/sidenav.php'
?>

<div id="layoutSidenav_content">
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
                            <?php echo form_open('/SeguridadUsuarioController/editarPerfil'); ?>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3 mb-md-0">
                                        <input class="form-control" id="nombre" type="text" name="nombre" value="<?php echo ($usuarioList['nombre']) ?>" placeholder="Nombre y apellidos" required autofocus />
                                        <label for="nombre">Nombre y apellidos</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input class="form-control" id="usuario" name="usuario" type="text" value="<?php echo ($usuarioList['usuario']) ?>" placeholder="Usuario" required />
                                        <label for="usuario">Usuario</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="email" type="email" name="email" value="<?php echo ($usuarioList['email']) ?>" placeholder="name@example.com" required />
                                <label for="email">Email </label>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3 mb-md-0">
                                        <input class="form-control" id="pais" type="text" name="pais" value="<?php echo ($usuarioList['pais']) ?>" placeholder="País" required />
                                        <label for="pais">País</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input class="form-control" id="institucion" name="institucion" type="text" value="<?php echo ($usuarioList['institucion']) ?>" placeholder="institucion" required />
                                        <label for="institucion">Institución</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3 mb-md-0">
                                        <input class="form-control" id="password" type="password" name="password" value="" placeholder="Entra la contraseña" />
                                        <label for="password">Contraseña</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3 mb-md-0">
                                        <input class="form-control" id="repassword" type="password" name="repassword" value="" placeholder="Confirme la contraseña" />
                                        <label for="repassword">Confirmar contraseña</label>
                                    </div>
                                </div>
                            </div>
                            <?php
                            echo form_hidden('id_usuario', $usuarioList['id_usuario']);
                            ?>
                            <div class="mt-4 mb-0">
                                <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Aceptar">
                                <a href="<?php echo base_url() ?>/Seguridad/Perfil" class="btn btn-danger btn-block">Cancelar</a>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'Includes/footer.php' ?>