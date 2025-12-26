<?php

use App\Controllers\EventoController;

include 'Includes/header.php';
include 'Includes/sidenav.php'

?>
<?php if ($sessionLogin->nivel_gestion==='Invitado'){ ?>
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
                        <?php echo form_open('/GrupoController/editarGrupo');?>
                        <div class="form-group">                            
                            <input id="nombre_grupo" class="form-control" type="text" name="nombre_grupo" placeholder="Nombre del grupo" value="<?php echo ($grupoList['nombre_grupo']) ?>" required autofocus >
                            <label for="nombre_grupo">Nombre del grupo</label>
                        </div>
                        <br />
                        <div class="form-group">                            
                            <input id="cant_doctorandos" class="form-control" type="text" name="cant_doctorandos" placeholder="Cantidad de doctorandos" value="<?php echo ($grupoList['cant_doctorandos']) ?>" required >
                            <label for="cant_doctorandos">Cantidad de doctorandos</label>
                        </div>
                        <br />
                        <div class="form-group">
                            <select class="form-select" name="id_institucion" id="id_institucion" required>
                                <?php foreach ($institucionesList as $row) { ?>
                                    <option value="<?php echo $row['id_institucion'] ?>" <?php if ($row['id_institucion'] == $grupoList['id_institucion']) {
                                                                                        echo 'selected';
                                                                                    } ?>><?php echo $row['nombre'] ?></option>
                                <?php } ?>

                            </select>
                        </div>


                        <br />
                        <?php
                        echo form_hidden('id_grupo', $grupoList['id_grupo']);
                        ?>
                        <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Aceptar">
                        <a href="<?php echo base_url() ?>/Grupo" class="btn btn-danger btn-block">Cancelar</a>
                        <?php echo form_close(); ?>


                    </div>
                </div>
            </div>

        </div>
    </main>





    <?php include 'Includes/footer.php' ?>