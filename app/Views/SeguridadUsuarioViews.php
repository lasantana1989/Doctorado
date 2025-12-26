<?php include "Includes/header.php" ?>
<?php include "Includes/sidenav.php" ?>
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
            <h1 class="mt-4"><?php echo $titulo; ?></h1>
            <div class="card mb-4">
                <div class="card-header">
                    <ul class="nav">
                        <li class="nav-item">
                            <a href="<?php echo base_url() ?>/Seguridad/Usuario/Adicionar" class="nav-link active">Adicionar usuario</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url() ?>/Seguridad/Usuario/Eliminados"">Usuarios eliminados</a>
                        </li>                        
                    </ul>
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Usuario</th>
                                <th>Email</th>
                                <th>País</th>
                                <th>Institucion</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nombre</th>
                                <th>Usuario</th>
                                <th>Email</th>
                                <th>País</th>
                                <th>Institucion</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            foreach ($usersList as $row) { ?>
                                <tr>
                                    <td><?php echo $row['nombre'] ?></td>
                                    <td><?php echo $row['usuario'] ?></td>
                                    <td><?php echo $row['email'] ?></td>
                                    <td><?php echo $row['pais'] ?></td>
                                    <td><?php echo $row['institucion'] ?></td>
                                    <td><?php echo $row['nombre_rol'] ?></td>
                                    <td><a href="<?php echo base_url() ?>/Seguridad/Usuario/Editar?id_usuario=<?php echo ($row['id_usuario']) ?>" class="btn btn-warning"><i class="fa fa-pencil fa-fw"></i></a>
                                        <a href="<?php echo base_url() ?>/Seguridad/Usuario/Borrar?id_usuario=<?php echo ($row['id_usuario']) ?>" class="btn btn-danger"><i class="fa fa-trash fa-fw"></i></a>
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