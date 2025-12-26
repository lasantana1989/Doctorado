<?php

use App\Controllers\SeguridadRolController;

include 'Includes/header.php';
include 'Includes/sidenav.php';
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
                    <h3><?php echo $titulo ?></h3>
                    <?php if (isset($errores)) { ?>
                        <div class="alert alert-danger">
                            <?php 
                            foreach ($errores as $error){
                                echo $error.'<br />';
                            }
                            ?>

                        </div>
                    <?php } ?>
                    <div class="card card-body">
                        <?php echo form_open('/SeguridadRolController/editarRol');

                        ?>
                        <div class="form-group">
                            <input id="titulo" class="form-control" type="text" name="nombre" placeholder="Nombre del rol" value="<?php echo ($rolesList['nombre']) ?>" required autofocus >
                        </div>
                        <br />
                        <div class="form-group">
                            <select class="form-select" name="nivel_gestion" required>
                                <option value="Administrador" <?php if ($rolesList['nivel_gestion'] === "Administrador") {
                                                                    echo 'selected';
                                                                } ?>>Administrador</option>
                                <option value="Gestor" <?php if ($rolesList['nivel_gestion'] === "Gestor") {
                                                            echo 'selected';
                                                        } ?>>Gestor</option>
                                <option value="Secretario" <?php if ($rolesList['nivel_gestion'] === "Secretario") {
                                                            echo 'selected';
                                                        } ?>>Secretario</option>
                                <option value="Coordinador" <?php if ($rolesList['nivel_gestion'] === "Coordinador") {
                                                            echo 'selected';
                                                        } ?>>Coordinador</option>
                                <option value="Invitado" <?php if ($rolesList['nivel_gestion'] === "Invitado") {
                                                            echo 'selected';
                                                        } ?>>Invitado</option>
                            </select>
                        </div>
                        <br />
                        <?php
                        echo form_hidden('id_rol', $rolesList['id_rol']);
                        ?>
                        <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Aceptar">
                        <a href="<?php echo base_url() ?>/Seguridad/Rol" class="btn btn-danger btn-block">Cancelar</a>
                        <?php echo form_close(); ?>


                    </div>
                </div>
            </div>

        </div>
    </main>





    <?php include 'Includes/footer.php' ?>