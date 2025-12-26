<?php include "Includes/header.php" ?>

<?php include "Includes/sidenav.php" ?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4"><?php echo $titulo; ?></h1>
            <div class="card mb-4">
                <div class="card-header">
                    <ul class="nav">
                        <li class="nav-item">
                            <a href="<?php echo base_url() ?>/Seguridad/Perfil/Editar?id_usuario=<?php echo $usersList['id_usuario']; ?>" class="nav-link active">Editar perfil</a>
                        </li>
                                                
                    </ul>
                </div>
                <div class="card-body">
                    <p>
                    <label for="nombre">Nombre y apellidos: </label> <label for="nombre" ><?php echo $usersList['nombre']; ?></label>
                    </p>
                    <p>
                    <label for="usuario" style="">Usuario: </label> <label for="usuario" ><?php echo $usersList['usuario']; ?></label>
                    </p>
                    <p>
                    <label for="email">Correo electrónico: </label> <label for="email" ><?php echo $usersList['email']; ?></label>
                    </p>
                    <p>
                    <label for="pais">País: </label> <label for="pais" ><?php echo $usersList['pais']; ?></label>
                    </p>
                    <p>
                    <label for="institucion">Institución: </label> <label for="institucion" ><?php echo $usersList['institucion']; ?></label>
                    </p>
                    <p>
                    <label for="rol">Rol: </label> <label for="rol" ><?php echo $rolesList['nombre']; ?></label>
                    </p>
                    <p>
                    <label for="nivel_gestion">Nivel de gestión: </label> <label for="nivel_gestion" ><?php echo $rolesList['nivel_gestion']; ?></label>
                    </p>
                </div>
            </div>
        </div>
    </main>

    <?php include "Includes/footer.php" ?>