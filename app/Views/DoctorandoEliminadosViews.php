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
        <div class="container-fluid px-4">
            <h1 class="mt-4"><?php echo $titulo; ?></h1>
            <div class="card mb-4">
                <div class="card-header">
                    <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url() ?>/Grupo/Mostrar?id_grupo=<?php echo ($grupoList) ?>">Lista de Doctorandos</a>
                        </li>                        
                    </ul>
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Nombre y apellidos</th>
                                <th>CI</th>
                                <th>Grupo</th> 
                                <th>Institucion Formadora</th> 
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nombre y apellidos</th>
                                <th>CI</th>
                                <th>Grupo</th> 
                                <th>Institucion Formadora</th> 
                                <th>Acciones</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            foreach ($doctorandosList as $row) { ?>
                                <tr>
                                <td><?php echo $row['nombre_apellidos'] ?></td>
                                    <td><?php echo $row['ci'] ?></td>
                                    <td><?php echo $row['nombre_grupo'] ?></td>
                                    <td><?php echo $row['nombre_institucion'] ?></td>
                                    <?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor' || $sessionLogin->nivel_gestion === 'Secretario') { ?>
                                    <td><a href="<?php echo base_url() ?>/Doctorando/Reingresar?id_doctorando=<?php echo ($row['id_doctorando']) ?>" class="btn btn-success"><i class="fa fa-arrow-alt-circle-up fa-fw"></i></a></td>
                                        <?php }else {  ?> Sin permisos <?php } ?>
                                    </td>
                                </tr>

                            <?php } ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </main>

    <?php include "Includes/footer.php" ?>