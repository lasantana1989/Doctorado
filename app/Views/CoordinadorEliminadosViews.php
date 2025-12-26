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
                            <a class="nav-link" href="<?php echo base_url() ?>/Coordinador">Lista de Coordinadores</a>
                        </li>                        
                    </ul>
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Nombre y apellidos</th>
                                <th>Grado Cientifico</th>
                                <th>Categoria Docente</th> 
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nombre y apellidos</th>
                                <th>Grado Cientifico</th>
                                <th>Categoria Docente</th> 
                                <th>Acciones</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            foreach ($coordinadoresList as $row) { ?>
                                <tr>
                                <td><?php echo $row['nombre_apellidos'] ?></td>
                                    <td><?php echo $row['grado_cientifico'] ?></td>
                                    <td><?php echo $row['categoria'] ?></td>
                                    <?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor' || $sessionLogin->nivel_gestion === 'Secretario') { ?>
                                    <td><a href="<?php echo base_url() ?>/Coordinador/Reingresar?id_coordinador=<?php echo ($row['id_coordinador']) ?>" class="btn btn-success"><i class="fa fa-arrow-alt-circle-up fa-fw"></i></a></td>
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