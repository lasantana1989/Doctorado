<?php 
    $sessionLogin = session();

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Grupo Doctorado</title>
        <link href="<?php echo base_url();?>/public/plantilla/css/style.css" rel="stylesheet" />
        <link href="<?php echo base_url();?>/public/plantilla/css/styles.css" rel="stylesheet" />
        <link href="<?php echo base_url();?>/public/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <script src="<?php echo base_url();?>/public/plantilla/js/all.js"></script>
          <!-- Favicons -->
<link rel="apple-touch-icon" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/apple-touch-icon.png" sizes="180x180">
<link rel="icon" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/favicon-32x32.png" sizes="32x32" type="image/png">
<link rel="icon" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/favicon-16x16.png" sizes="16x16" type="image/png">
<link rel="manifest" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/manifest.json">
<link rel="mask-icon" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/safari-pinned-tab.svg" color="#7952b3">
<link rel="icon" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/favicon.ico">
<meta name="theme-color" content="#7952b3">
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="<?php echo base_url();?>">Grupo Doctorado</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar menu-->
            <ul class="navbar-nav ms-auto me-0 me-md-3 my-2 my-md-0">
				<li class="nav-item">
					<a class="nav-link" href="<?php echo base_url(); ?>/Programas">Programa de formacion</a>
				</li>
                <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url(); ?>/marco">Marco Legal</a>
				</li>
				<li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          Documentacion
          </a>
          <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navbarDarkDropdownMenuLink">
            <li><a class="dropdown-item" href="<?php echo base_url();?>/public/documentacion/Planilla_Solicitud.docx">Planilla solicitud de ingreso</a></li>
            <li><a class="dropdown-item" href="<?php echo base_url();?>/public/documentacion/Plan_individual.doc">Plan individual</a></li>
            <li><a class="dropdown-item" href="<?php echo base_url();?>/public/documentacion/AVAL_PARTICIPACIÓN.docx">Aval de participacion</a></li>
            <li><a class="dropdown-item" href="<?php echo base_url();?>/public/documentacion/Registrocréditos.doc">Registro de Créditos</a></li>
          </ul>
        </li>
			</ul>
            
			
            <!-- Navbar Registro/Login-->
            <?php if ($sessionLogin->usuario==null){ ?>
                <a href="<?php echo base_url();?>/Login" class="btn btn-info ms-auto ms-md-0 me-3 me-lg-4">Entrar</a>
            <?php }else {?>
                <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4 ">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php echo $sessionLogin->nombre ?><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="<?php echo base_url();?>/Seguridad/Perfil">Perfil</a></li>
                        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="<?php echo base_url();?>/Logout">Salir</a></li>
                    </ul>
                </li>
                </ul>
            <?php } ?>   
                     
        </nav>






	