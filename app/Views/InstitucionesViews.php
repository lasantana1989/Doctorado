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
                            <?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor' || $sessionLogin->nivel_gestion === 'Secretario') { ?>
                                <a href="<?php echo base_url() ?>/Institucion/Adicionar" class="nav-link active">Adicionar Institucion</a>
                            <?php } ?>    
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url() ?>/Institucion/Eliminados">Instituciones Eliminadas</a>
                        </li>                        
                    </ul>
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Presidente de la comision</th>                                
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nombre</th>
                                <th>Presidente de la comision</th>
                                <th>Acciones</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            foreach ($institucionesList as $row) { ?>
                                <tr>
                                    <td><?php echo $row['nombre'] ?></td>
                                    <td><?php echo $row['presidente'] ?></td>
                                    <td>
                                    <?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor' || $sessionLogin->nivel_gestion === 'Secretario') { ?>
                                    <a href="<?php echo base_url() ?>/Institucion/Editar?id_institucion=<?php echo ($row['id_institucion']) ?>" class="btn btn-warning"><i class="fa fa-pencil fa-fw"></i></a>
                                        <a href="<?php echo base_url() ?>/Institucion/Borrar?id_institucion=<?php echo ($row['id_institucion']) ?>" class="btn btn-danger"><i class="fa fa-trash fa-fw"></i></a>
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