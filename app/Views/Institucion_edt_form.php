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
                        <?php echo form_open('/InstitucionController/editarInstitucion');?>
                        <div class="form-group">
                            <label for="nombre">Nombre del evento</label>
                            <input id="nombre" class="form-control" type="text" name="nombre" placeholder="Nombre del evento" value="<?php echo ($institucionList['nombre']) ?>" required autofocus >
                        </div>
                        <br />
                        <div class="form-group">
                            <label for="presidente">Presidente de la comision<</label>
                            <input id="presidente" class="form-control" type="text" name="presidente" placeholder="Presidente de la comision de grado" value="<?php echo ($institucionList['presidente']) ?>" required >
                        </div>
                        <br />
                        
                        <?php
                        echo form_hidden('id_institucion', $institucionList['id_institucion']);
                        ?>
                        <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Aceptar">
                        <a href="<?php echo base_url() ?>/Institucion" class="btn btn-danger btn-block">Cancelar</a>
                        <?php echo form_close(); ?>


                    </div>
                </div>
            </div>

        </div>
    </main>





    <?php include 'Includes/footer.php' ?>