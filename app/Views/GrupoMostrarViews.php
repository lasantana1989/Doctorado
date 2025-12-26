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
    <?php if ($grupoList==null){ ?>
        <script>
            alert ('Debe seleccionar un grupo');
            window.location='<?php echo base_url();?>/Grupo'
        </script> 
    
    <?php }else {  ?>
        <div class="container-fluid px-4">
            <h1 class="mt-4"><?php echo $titulo; ?> <?php echo $grupoList['nombre_grupo']; ?></h1>
            <div class="card mb-4">
                <div class="card-header">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <h5 class="mt-4">Cantidad de doctorandos: <?php echo $grupoList['cant_doctorandos']; ?></h5>
                        </div>
                        <div class="col-md-8">
                            <h5 class="mt-4">Institucion formadora <br/> <?php echo $institucionList['nombre']; ?>
                        </div>
                    </div>
                </div>  
                <div class="card-body">  
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <table>
                                <tr>
                                    <td>Coordinadores del grupo</td>
                                    <td></td>
                                </tr>
                                <?php foreach ($coordinadoresGrupoList as $row){ ?>
                                <tr>
                                    <td><?php echo $row['nombre_apellidos'] ?></td>
                                    <td><?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor' || $sessionLogin->nivel_gestion === 'Secretario') { ?>    
                                        <a href="<?php echo base_url() ?>/Grupo/eliminarAsignacion?id_coordinador=<?php echo ($row['id_coordinador']) ?>&id_grupo=<?php echo ($row['id_grupo']) ?>" ><i class="fa fa-trash fa-fw"></i></a>
                                    <?php } ?>
                                    </td>
                                </tr>
                                <?php } ?>
                            </table>                            
                        </div>
                        <div class="col-md-1"></div>
                        <!-- Asignar coordinador a grupo --> 
                        <div class="col-md-7">
                            <?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor' || $sessionLogin->nivel_gestion === 'Secretario'|| $sessionLogin->nivel_gestion === 'Coordinador') { ?>
                                <?php echo form_open('/GrupoController/asignarCoodinador');?>
                                <?php csrf_field(); ?>                                    
                                    <div class="form-group">
                                        <label for="id_coordinador">Asigne un coordinador al grupo</label>
                                        <select class="form-select" name="id_coordinador" id="id_coordinador" required>
                                        <?php foreach ($coordinadoresList as $row) { ?>
                                            <option value="<?php echo $row['id_coordinador'] ?>"><?php echo $row['nombre_apellidos'] ?></option>
                                        <?php } ?>
                                        </select>
                                    </div>
                                    <br /> 
                                    <?php
                                        echo form_hidden('id_grupo', $grupoList['id_grupo']);
                                    ?>
                                    <input type="submit" class="btn btn-success btn-block" name="aceptar" value="Asignar">                                    
                                    <?php echo form_close(); ?>
                            <?php } ?>
                        </div>
                    </div>
                              
                </div>                                  
            </div>
        </div>
        
         <!-- Lista de doctorando del grupo-->  
        <div class="container-fluid px-4">
            <div class="card-header">
                <ul class="nav">
                    <li class="nav-item">
                        <?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor' || $sessionLogin->nivel_gestion === 'Secretario'|| $sessionLogin->nivel_gestion === 'Coordinador') { ?> 
                            <a href="<?php echo base_url() ?>/Doctorando/Adicionar?id_grupo=<?php echo ($grupoList['id_grupo']) ?>" class="nav-link active">Adicionar doctorando</a>
                        <?php } ?>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url() ?>/Doctorando/Eliminados?id_grupo=<?php echo ($grupoList['id_grupo']) ?>">Doctorandos eliminadas</a>
                    </li>                        
                </ul>
            </div>
            <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Nombre y apellidos</th>
                                <th>CI</th>
                                <th>Correo</th>   
                                <th>Grado cientifico</th>
                                <th>Ver mas</th>                              
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nombre y apellidos</th>
                                <th>CI</th>
                                <th>Correo</th>   
                                <th>Grado cientifico</th>
                                <th>Ver mas</th>                              
                                <th>Acciones</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            foreach ($doctorandosList as $row) { ?>
                                <tr>
                                    <td><?php echo $row['nombre_apellidos'] ?></td>
                                    <td><?php echo $row['ci'] ?></td>
                                    <td><?php echo $row['correo'] ?></td> 
                                    <td><?php echo $row['grado_cientifico'] ?></td>                                    
                                    <td><a href="<?php echo base_url() ?>/Doctorando/Mostrar?id_doctorando=<?php echo ($row['id_doctorando']) ?>" >Ver</a></td>
                                    <td>
                                    <?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor' || $sessionLogin->nivel_gestion === 'Secretario'|| $sessionLogin->nivel_gestion === 'Coordinador') { ?>    
                                        <a href="<?php echo base_url() ?>/Doctorando/Editar?id_doctorando=<?php echo ($row['id_doctorando']) ?>" class="btn btn-warning"><i class="fa fa-pencil fa-fw"></i></a>
                                        <a href="<?php echo base_url() ?>/Doctorando/Borrar?id_doctorando=<?php echo ($row['id_doctorando']) ?>" class="btn btn-danger"><i class="fa fa-trash fa-fw"></i></a>
                                    <?php }else {  ?> Sin permisos <?php } ?>
                                    </td>
                                </tr>

                            <?php } ?>
                        </tbody>

                    </table>
            </div>
                
        </div>    
            
   
<?php } ?>
</main>
    
<?php include "Includes/footer.php" ?>