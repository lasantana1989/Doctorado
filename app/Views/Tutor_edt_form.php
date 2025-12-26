<?php

use App\Controllers\EventosController;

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
                        <?php echo form_open('/TutorController/editarTutor');?>
                        <?php csrf_field(); ?>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0">                                       
                                    <input class="form-control" id="nombre_apellidos" type="text" name="nombre_apellidos" value="<?php echo ($tutorList['nombre_apellidos']) ?>" placeholder="Nombre y apellidos" required autofocus />  
                                    <label for="nombre_apellidos">Nombre y apellidos</label>                                               
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">
                                    <input class="form-control" id="ci" name="ci" type="text" value="<?php echo ($tutorList['ci']) ?>" placeholder="CI" required/>                                            
                                    <label for="ci">CI</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="telefono" name="telefono" type="text" value="<?php echo ($tutorList['telefono']) ?>" placeholder="Telefono" required/>                                            
                                    <label for="telefono">Telefono</label>
                                </div>
                            </div>
                        </div>                        
                        <br />
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0">                                        
                                    <input class="form-control" id="direccion" type="text" name="direccion" value="<?php echo ($tutorList['direccion']) ?>" placeholder="Direccion Particular" required autofocus />                                                
                                    <label for="direccion">Direccion particular</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="provincia" name="provincia" type="text" value="<?php echo ($tutorList['provincia']) ?>" placeholder="Provincia" required/>                                            
                                    <label for="provincia">Provincia</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="municipio" name="municipio" type="text" value="<?php echo ($tutorList['municipio']) ?>" placeholder="Municipio" required/>                                            
                                    <label for="municipio">Municipio</label>
                                </div>
                            </div>                            
                        </div>                        
                        <br />
                        <div class="row mb-3">
                            <div class="col-md-5">
                                <div class="form-floating mb-3 mb-md-0">                                       
                                    <input class="form-control" id="orcid" type="text" name="orcid" value="<?php echo ($tutorList['orcid']) ?>" placeholder="Codigo ORCID" required  />                                                
                                    <label for="orcid">Codigo ORCID</label> 
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="correo" name="correo" type="text" value="<?php echo ($tutorList['correo']) ?>" placeholder="Correo" required/>                                            
                                    <label for="correo">Correo</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating mb-3 mb-md-0">                                       
                                    <input class="form-control" id="grado_cientifico" type="text" name="grado_cientifico" value="<?php echo ($tutorList['grado_cientifico']) ?>" placeholder="Grado cientifico" required  />                                                
                                    <label for="grado_cientifico">Grado cientifico</label> 
                                </div>
                            </div>
                        </div>                        
                        <br />                                         
                       
                        <div class="row mb-3">
                            <div class="col-md-5">
                                <div class="form-floating mb-3 mb-md-0">                                     
                                    <input class="form-control" id="centro_trabajo" type="text" name="centro_trabajo" value="<?php echo ($tutorList['centro_trabajo']) ?>" placeholder="Centro de trabajo" required  />                                                
                                    <label for="centro_trabajo">Centro de trabajo</label>   
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="cargo" name="cargo" type="text" value="<?php echo ($tutorList['cargo']) ?>" placeholder="Cargo" required/>                                            
                                    <label for="cargo">Cargo</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="categoria" name="categoria" type="text" value="<?php echo ($tutorList['categoria']) ?>" placeholder="Categoria academica" required/>                                            
                                    <label for="categoria">Categoria academica</label>
                                </div>
                            </div>
                        </div>                        
                        <br />                               
                        <?php
                        echo form_hidden('id_tutor', $tutorList['id_tutor']);
                        ?> 
                        <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Aceptar">
                        <a href="<?php echo base_url() ?>/Tutor" class="btn btn-danger btn-block">Cancelar</a>
                        <?php echo form_close(); ?>

                    </div>
                </div>
            </div>

        </div>
    </main>





<?php include 'Includes/footer.php' ?>