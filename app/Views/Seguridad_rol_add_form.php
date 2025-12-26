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
                        <?php echo form_open('/SeguridadRolController/adicionarRol');?>
                        <?php csrf_field(); ?>
                        <div class="form-group">
                            <input id="titulo" class="form-control" type="text" name="nombre" value="<?php echo set_value('nombre') ?>" placeholder="Nombre del rol" required autofocus>
                        </div>
                        <br />
                        <div class="form-group">
                            <select class="form-select" name="nivel_gestion" required>
                                <option value="Administrador">Administrador</option>
                                <option value="Gestor">Gestor</option>
                                <option value="Secretario">Secretario</option>
                                <option value="Coordinador">Coordinador</option>
                                <option value="Invitado">Invitado</option>
                            </select>
                        </div>
                        <br />
                        <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Aceptar">
                        <a href="<?php echo base_url() ?>/Seguridad/Rol" class="btn btn-danger btn-block">Cancelar</a>
                        <?php echo form_close(); ?>


                    </div>
                </div>
            </div>

        </div>
    </main>





<?php include 'Includes/footer.php' ?>