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
                        <?php echo form_open('/DoctorandoController/editarDoctorando');?>
                        <?php csrf_field(); ?>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="form-floating mb-3 mb-md-0">                                       
                                    <input class="form-control" id="nombre_apellidos" type="text" name="nombre_apellidos" value="<?php echo ($doctorandoList['nombre_apellidos']) ?>" placeholder="Nombre y apellidos" required autofocus />  
                                    <label for="nombre_apellidos">Nombre y apellidos</label>                                               
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">
                                    <input class="form-control" id="ci" name="ci" type="text" value="<?php echo ($doctorandoList['ci']) ?>" placeholder="CI" required/>                                            
                                    <label for="ci">CI</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="edad" name="edad" type="text" value="<?php echo ($doctorandoList['edad']) ?>" placeholder="Edad" required/>                                            
                                    <label for="edad">Edad</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="telefono" name="telefono" type="text" value="<?php echo ($doctorandoList['telefono']) ?>" placeholder="Telefono" required/>                                            
                                    <label for="telefono">Telefono</label>
                                </div>
                            </div>
                        </div>                        
                        <br />
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0">                                        
                                    <input class="form-control" id="direccion" type="text" name="direccion" value="<?php echo ($doctorandoList['direccion']) ?>" placeholder="Direccion Particular" required autofocus />                                                
                                    <label for="direccion">Direccion particular</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="provincia" name="provincia" type="text" value="<?php echo ($doctorandoList['provincia']) ?>" placeholder="Provincia" required/>                                            
                                    <label for="provincia">Provincia</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="municipio" name="municipio" type="text" value="<?php echo ($doctorandoList['municipio']) ?>" placeholder="Municipio" required/>                                            
                                    <label for="municipio">Municipio</label>
                                </div>
                            </div>                            
                        </div>                        
                        <br />
                        <div class="row mb-3">
                            <div class="col-md-5">
                                <div class="form-floating mb-3 mb-md-0">                                       
                                    <input class="form-control" id="orcid" type="text" name="orcid" value="<?php echo ($doctorandoList['orcid']) ?>" placeholder="Codigo ORCID" required  />                                                
                                    <label for="orcid">Codigo ORCID</label> 
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="correo" name="correo" type="text" value="<?php echo ($doctorandoList['correo']) ?>" placeholder="Correo" required/>                                            
                                    <label for="correo">Correo</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating mb-3 mb-md-0">                                       
                                    <input class="form-control" id="grado_cientifico" type="text" name="grado_cientifico" value="<?php echo ($doctorandoList['grado_cientifico']) ?>" placeholder="Grado cientifico" required  />                                                
                                    <label for="grado_cientifico">Grado cientifico</label> 
                                </div>
                            </div>
                        </div>                        
                        <br />                         
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="form-floating mb-3 mb-md-0">                                     
                                    <input class="form-control" id="centro_trabajo" type="text" name="centro_trabajo" value="<?php echo ($doctorandoList['centro_trabajo']) ?>" placeholder="Centro de trabajo" required  />                                                
                                    <label for="centro_trabajo">Centro de trabajo</label>   
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="cargo" name="cargo" type="text" value="<?php echo ($doctorandoList['cargo']) ?>" placeholder="Cargo" required/>                                            
                                    <label for="cargo">Cargo</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating">                                    
                                    <input class="form-control" id="categoria" name="categoria" type="text" value="<?php echo ($doctorandoList['categoria']) ?>" placeholder="Categoria academica" required/>                                            
                                    <label for="categoria">Categoria academica</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-floating">                                    
                                <select class="form-select" name="id_grupo" id="id_grupo" required>
                                    <?php foreach ($gruposList as $row) { ?>
                                        <option value="<?php echo $row['id_grupo'] ?>" <?php if ($row['id_grupo'] == $doctorandoList['id_grupo']) {
                                                                                            echo 'selected';
                                                                                        } ?>><?php echo $row['nombre_grupo'] ?></option>
                                    <?php } ?>

                                </select> 
                                    <label for="id_grupo">Grupo</label>
                                </div>
                            </div>
                        </div>                        
                        <br />  
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0">                                     
                                    <input class="form-control" id="tema_investigacion" type="text" name="tema_investigacion" value="<?php echo ($doctorandoList['tema_investigacion']) ?>" placeholder="Tema de investigación" required  />                                                
                                    <label for="tema_investigacion">Tema de investigación</label>   
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">                                                                        
                                    <textarea id="resumen" class="form-control" name="resumen" value="<?php echo ($doctorandoList['resumen']) ?>" placeholder="Resumen biográfico" required></textarea>
                                    <label for="resumen">Resumen biográfico</label>
                                </div>
                            </div>
                        </div>                        
                        <br />                              
                        <?php
                        
                        echo form_hidden('id_doctorando', $doctorandoList['id_doctorando']);
                        
                        ?> 
                        <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Aceptar">
                        <a href="<?php echo base_url() ?>/Grupo/Mostrar?id_grupo=<?php echo ($doctorandoList['id_grupo']) ?>" class="btn btn-danger btn-block">Cancelar</a>
                        <?php echo form_close(); ?>

                    </div>
                </div>
            </div>

        </div>
    </main>





<?php include 'Includes/footer.php' ?>