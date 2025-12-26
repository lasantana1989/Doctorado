<?php include "Includes/header.php" ?>

<?php include "Includes/sidenav.php" ?>

<?php if ($sessionLogin->nivel_gestion==='Invitado'){ ?>
  <script>
    alert ('Su rol no tiene permisos para interactuar en el sistema');
    window.location='<?php echo base_url();?>/Seguridad/Perfil'
  </script>
    
<?php } ?>


<div id="layoutSidenav_content">
    <main>
    <?php if ($doctorandoList==null){ ?>
        <script>
            alert ('Debe seleccionar un doctorando');
            window.location='<?php echo base_url();?>/Grupo'
        </script> 
    
    <?php }else {  ?>
        <div class="container-fluid px-4">
            <h1 class="mt-4"><?php echo $titulo; ?> <?php echo $doctorandoList['nombre_apellidos']; ?></h1>
            <div class="card mb-4">
                 <!-- Información Personal--> 
                <div class="card-header">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="mt-4">Información Personal</h5>
                        </div>                        
                    </div>
                </div>  
                <div class="card-body">  
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <h5 class="mt-4">CI:<br/> <?php echo $doctorandoList['ci']; ?></h5>                           
                        </div>
                        <div class="col-md-3">
                            <h5 class="mt-4">Telefono:<br/> <?php echo $doctorandoList['telefono']; ?></h5>                           
                        </div> 
                        <div class="col-md-3">
                            <h5 class="mt-4">Correo:<br/> <?php echo $doctorandoList['correo']; ?></h5>                           
                        </div> 
                        <div class="col-md-3">
                            <h5 class="mt-4">Edad:<br/> <?php echo $doctorandoList['edad']; ?></h5>                           
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <h5 class="mt-4">Dirección:<br/> <?php echo $doctorandoList['direccion']; ?></h5>                           
                        </div>
                        <div class="col-md-4">
                            <h5 class="mt-4">Municipio:<br/> <?php echo $doctorandoList['municipio']; ?></h5>                           
                        </div> 
                        <div class="col-md-4">
                            <h5 class="mt-4">Provincia:<br/> <?php echo $doctorandoList['provincia']; ?></h5>                           
                        </div> 
                    </div>          
                </div>                                  
            </div>
            <div class="card mb-4">
                <!-- Información Profesional--> 
                <div class="card-header">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="mt-4">Información Profesional</h5>
                        </div>                        
                    </div>
                </div>  
                <div class="card-body">  
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <h5 class="mt-4">Centro de trabajo:<br/> <?php echo $doctorandoList['centro_trabajo']; ?></h5>                           
                        </div>
                        <div class="col-md-2">
                            <h5 class="mt-4">Cargo:<br/> <?php echo $doctorandoList['cargo']; ?></h5>                           
                        </div> 
                        <div class="col-md-4">
                            <h5 class="mt-4">Orcid:<br/> <?php echo $doctorandoList['orcid']; ?></h5>                           
                        </div> 
                        <div class="col-md-3">
                            <h5 class="mt-4">Grado científico:<br/> <?php echo $doctorandoList['grado_cientifico']; ?></h5>                           
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <h5 class="mt-4">Categoría academica:<br/> <?php echo $doctorandoList['categoria']; ?></h5>                           
                        </div>
                        <div class="col-md-4">
                            <h5 class="mt-4">Grupo:<br/> <?php echo $grupoList['nombre_grupo']; ?></h5>                           
                        </div> 
                        <div class="col-md-4">
                            <h5 class="mt-4">Institución Formadora:<br/> <?php echo $institucionList['nombre']; ?></h5>                           
                        </div> 
                    </div>  
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="mt-4">Tema de investigación:<br/> <?php echo $doctorandoList['tema_investigacion']; ?></h5>                           
                        </div>
                        <div class="col-md-6">
                            <h5 class="mt-4">Resumen:<br/> <?php echo $doctorandoList['resumen']; ?></h5>                           
                        </div>                          
                    </div>
                            
                </div>                                  
            </div>
            <div class="card mb-4">
                <!-- Asignacion de tutores--> 
                <div class="card-header">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="mt-4">Tutores</h5>
                        </div>                        
                    </div>
                </div>  
                <div class="card-body">  
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <table>
                                <tr>
                                    <td>Tutores del doctorando</td>
                                    <td></td>
                                </tr>
                                <?php foreach ($tutoresDoctorandoList as $row){ ?>
                                <tr>
                                    <td><?php echo $row['nombre_apellidos'] ?></td>
                                    <td><?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor' || $sessionLogin->nivel_gestion === 'Secretario'|| $sessionLogin->nivel_gestion === 'Coordinador') { ?>    
                                        <a href="<?php echo base_url() ?>/Doctorando/eliminarAsignacion?id_tutor=<?php echo ($row['id_tutor']) ?>&id_doctorando=<?php echo ($row['id_doctorando']) ?>" ><i class="fa fa-trash fa-fw"></i></a>
                                    <?php } ?>
                                    </td>
                                </tr>
                                <?php } ?>
                            </table>
                        </div>
                        <div class="col-md-1">
                                                     
                        </div> 
                        <div class="col-md-7">
                            <?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor' || $sessionLogin->nivel_gestion === 'Secretario'|| $sessionLogin->nivel_gestion === 'Coordinador') { ?>
                                <?php echo form_open('/DoctorandoController/asignarTutor');?>
                                <?php csrf_field(); ?>                                    
                                    <div class="form-group">
                                        <label for="id_tutor">Asigne un ttutor al Doctorando</label>
                                        <select class="form-select" name="id_tutor" id="id_tutor" required>
                                        <?php foreach ($tutoresList as $row) { ?>
                                            <option value="<?php echo $row['id_tutor'] ?>"><?php echo $row['nombre_apellidos'] ?></option>
                                        <?php } ?>
                                        </select>
                                    </div>
                                    <br /> 
                                    <?php
                                        echo form_hidden('id_doctorando', $doctorandoList['id_doctorando']);
                                    ?>
                                    <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Asignar">                                    
                                    <?php echo form_close(); ?>
                            <?php } ?>
                                                     
                        </div> 
                    </div>                 
                            
                </div>                                  
            </div>
        </div>     
            
            
   
<?php } ?>
</main>
    
<?php include "Includes/footer.php" ?>