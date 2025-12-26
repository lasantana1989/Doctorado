<?php if ($sessionLogin->usuario==null){ ?>
  <script>
    alert ('Debe registrarse en sistema');
    window.location='<?php echo base_url();?>/Login'
  </script>
    
<?php } ?>
<div id="layoutSidenav">
  <div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
      <div class="sb-sidenav-menu">
        <div class="nav">
          <!-- Gestionar Perfil de usuario-->
          <div class="sb-sidenav-menu-heading">Perfil</div>
          <a class="nav-link" href="<?php echo base_url(); ?>/Seguridad/Perfil">
            <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
            Gestionar Perfil
          </a>
          <!-- Modulo de Seguridad-->
          <?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor') { ?>
            <div class="sb-sidenav-menu-heading">Seguridad</div>
            <!-- Modulo de Seguridad Gestionar Rol-->
            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseRoles" aria-expanded="false" aria-controls="collapseRoles">
              <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
              Roles
              <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <!-- Modulo de Seguridad Gestionar Rol Acciones-->
            <div class="collapse" id="collapseRoles" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
              <nav class="sb-sidenav-menu-nested nav">
                <a class="nav-link" href="<?php echo base_url() ?>/Seguridad/Rol">Lista de Roles</a>
                <a class="nav-link" href="<?php echo base_url() ?>/Seguridad/Rol/Adicionar">Adicionar Rol</a>
                <a class="nav-link" href="<?php echo base_url() ?>/Seguridad/Rol/Eliminados">Roles Eliminados</a>
              </nav>
            </div>
            <!-- Modulo de Seguridad Gestionar Usuario-->
            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseUsuarios" aria-expanded="false" aria-controls="collapseUsuarios">
              <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
              Usuarios
              <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <!-- Modulo de Seguridad Gestionar Usuario Acciones-->
            <div class="collapse" id="collapseUsuarios" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
              <nav class="sb-sidenav-menu-nested nav">
                <a class="nav-link" href="<?php echo base_url() ?>/Seguridad/Usuario">Lista de Usuarios</a>
                <a class="nav-link" href="<?php echo base_url() ?>/Seguridad/Usuario/Adicionar">Adicionar Usuario</a>
                <a class="nav-link" href="<?php echo base_url() ?>/Seguridad/Usuario/Eliminados">Usuarios Eliminados</a>
              </nav>
            </div>
          <?php  } ?>
          <!-- Fin del Modulo de Seguridad-->
          <!-- Modulo de Gestion de doctorandos-->
          <?php if ($sessionLogin->nivel_gestion === 'Administrador' || $sessionLogin->nivel_gestion === 'Gestor'||$sessionLogin->nivel_gestion === 'Secretario'||$sessionLogin->nivel_gestion === 'Coordinador') { ?>
          <div class="sb-sidenav-menu-heading">Gestión de Doctorado</div>
          <!-- Modulo de Gestionar Instituciones-->
          <a class="nav-link" href="<?php echo base_url(); ?>/Institucion">
            <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
            Instituciones
          </a>
          <!-- Fin del Modulo de Instituciones--> 
          <!-- Modulo de Gestionar Grupos-->
          <a class="nav-link" href="<?php echo base_url(); ?>/Grupo">
            <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
            Grupos
          </a>
          <!-- Fin del Modulo de Grupos--> 
          <!-- Modulo de Gestionar Coordinador-->
          <a class="nav-link" href="<?php echo base_url(); ?>/Coordinador">
            <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
            Coordinadores
          </a>
          <!-- Fin del Modulo de Coordinador--> 
           <!-- Modulo de Gestionar Tutor-->
          <a class="nav-link" href="<?php echo base_url(); ?>/Tutor">
            <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
            Tutores
          </a>
          <!-- Fin del Modulo de Tutor-->
          <?php  } ?>
          <!-- Fin del Modulo de Gestion de doctorandos--> 
          
        </div>
      </div>
      <div class="sb-sidenav-footer">
        <div class="small">Logged in as: <?php echo $sessionLogin->nivel_gestion ?></div>

      </div>
    </nav>
  </div>