<?php

use App\Controllers\SeguridadUsuarioController;

include 'Includes/header.php';
include 'Includes/sidenav.php'
?>
<?php if ($sessionLogin->nivel_gestion==='Invitado'||$sessionLogin->nivel_gestion==='Coordinador'||
        $sessionLogin->nivel_gestion==='Secretario'){ ?>
  <script>
    alert ('Su rol no tiene permisos para interactuar en el sistema');
    window.location='<?php echo base_url();?>/Seguridad/Perfil'
  </script>
    
<?php } ?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            <div class="row">
                <div class="col-10">
                    <h3><?php echo $titulo; ?></h3>
                    <?php if (isset($errores)) { ?>
                        <div class="alert alert-danger">
                            <?php
                            foreach ($errores as $error) {
                                echo $error . '<br />';
                            }
                            ?>

                        </div>
                    <?php } ?>
                    <div class="card card-body">
                        <?php echo form_open('/SeguridadUsuarioController/editarUsuario'); ?>
                        <div class="form-group">
                            <input id="nombre" class="form-control" type="text" name="nombre" placeholder="Nombre y apellidos" value="<?php echo ($usuarioList['nombre']) ?>" autofocus required>
                        </div>
                        <br />
                        <div class="form-group">
                            <input id="usuario" class="form-control" type="text" name="usuario" placeholder="Nombre de usuario" value="<?php echo ($usuarioList['usuario']) ?>" required>
                        </div>
                        <br />
                        <div class="form-group">
                            <input id="email" class="form-control" type="email" name="email" placeholder="Correo electronico" value="<?php echo ($usuarioList['email']) ?>" required>
                        </div>
                        <br />
                        <div class="form-group">
                            <input id="pais" class="form-control" type="text" name="pais" placeholder="País" value="<?php echo ($usuarioList['pais']) ?>" required>
                        </div>
                        <br />
                        <div class="form-group">
                            <input id="institucion" class="form-control" type="text" name="institucion" placeholder="Institución" value="<?php echo ($usuarioList['institucion']) ?>" required>
                        </div>
                        <br />
                        <div class="form-group">
                            <input id="password" class="form-control" type="password" name="password" placeholder="Contraseña" value="">
                        </div>
                        <br />
                        <div class="form-group">
                            <select class="form-select" name="id_rol" id="id_rol" required>
                                <?php foreach ($rolesList as $row) { ?>
                                    <option value="<?php echo $row['id_rol'] ?>" <?php if ($row['id_rol'] == $usuarioList['id_rol']) {
                                                                                        echo 'selected';
                                                                                    } ?>><?php echo $row['nombre'] ?></option>
                                <?php } ?>

                            </select>
                        </div>
                        <br />
                        <?php
                        echo form_hidden('id_usuario', $usuarioList['id_usuario']);
                        ?>
                        <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Aceptar">
                        <a href="<?php echo base_url() ?>/Seguridad/Usuario" class="btn btn-danger btn-block">Cancelar</a>
                        <?php echo form_close(); ?>


                    </div>
                </div>
            </div>

        </div>
    </main>





    <?php include 'Includes/footer.php' ?>