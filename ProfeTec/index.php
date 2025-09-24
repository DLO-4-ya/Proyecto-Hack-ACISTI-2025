<?php

$servername = "localhost";  
$username   = "root";   
$password   = "";           
$dbname     = "profe_tec";    

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
} else {
    $sql="SELECT * FROM profes";
    $result= $conn->query($sql);
    $rows=array();
    while ($row = $result->fetch_assoc()){
        $rows[]=$row; 
    
    }

    $jsonDatos = json_encode($rows, JSON_UNESCAPED_UNICODE);


    $conn->close();

}
?>
<!DOCTYPE HTML>
<html>
	<head>
		<title>Profe Tec</title>
		<script>
document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("cboBusqueda");
    const resultados = document.getElementById("resultados");

    const BD = <?php echo $jsonDatos; ?>;

    input.addEventListener("keyup", () => {
        const valor = input.value.toLowerCase();
        resultados.innerHTML = "";

        const filtrados = BD.filter(item => 
            item.nombre.toLowerCase().includes(valor) || 
            item.materia_impartida.toLowerCase().includes(valor)
        );

        if(filtrados.length === 0) {
            resultados.innerHTML = "<p>No se encontraron resultados</p>";
        } else {
            filtrados.forEach(item => {
                const div = document.createElement("div");
                div.innerHTML = `<strong>${item.nombre}</strong> - ${item.materia_impartida}<br>${item.descripcion}`;
                div.style.borderBottom = "1px solid #ccc";
                div.style.padding = "5px 0";
                resultados.appendChild(div); 
            });
        }
        if (valor===null || valor==="") {
            resultados.innerHTML="";
        }
    });
});
</script>
		<link rel="icon" type="image/png" href="/icono.png">
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="assets/css/main.css" />
		<noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
	</head>
	<body class="is-preload">

		<!-- Wrapper -->
			<div id="wrapper">

				<!-- Header -->
					<header id="header" class="alt">
						<span class="logo"><img src="images/logo.png" alt="" /></span>
						<h1>Profe Tec</h1>
						<p>Un sitio de alumnos, para alumnos<br />
						hecho por <a href="monos.html">Monkys</a></p>
						<a href="#second" class="button primary">buscar profesores</a>
					</header>
					<span class="image"><img src="images/curso de ingles.png" alt="" /></span>
				<!-- Nav -->
					<nav id="nav">
						<ul>
							<li><a href="#intro" class="active">Introduction</a></li>
							<li><a href="#first">Cursos complementarios</a></li>
							<li><a href="#second">buscar profesores</a></li>
							<li><a href="#cta">Iniciar sesion</a></li>
						</ul>
					</nav>

				<!-- Main -->
					<div id="main">

						<!-- Introduction -->
							<section id="intro" class="main">
								<div class="spotlight">
									<div class="content">
										<header class="major">
											<h2>Introduccion</h2>
										</header>
										<p>Esta página web brinda a los tecnológicos un acceso centralizado a la información de los profesores, incluyendo disponibilidad, horarios y calificaciones. También ofrece datos sobre cursos y actividades extracurriculares, además de anuncios universitarios para mantener informada a la comunidad y financiar la plataforma sin costo para los usuarios. Su objetivo es mejorar la experiencia educativa y optimizar la comunicación entre estudiantes, profesores e institución.</p>
									</div>
									<span class="image"><img src="images/tecnm.png" alt="tecnologicos de mexico" /></span>
								</div>
							</section>

						<!-- First Section -->
							<section id="first" class="main special">
								<header class="major">
									<h2>Cursos complementarios</h2>
								</header>
								<ul class="features">
									<li>
										<span class="image"><img src="images/curso lenguas.jpg" alt="lenguas" /></span>
										<h3>Clases de lengua</h3>
										<p>Inscribete a aprender un idioma nuevo, o saca el cerificado de ingles.</p>
										<a href="generic.html" class="button primary">registrarse</a>
									</li>
									<li>
										<span class="image"><img src="images/curso nat.jpg" alt="natacion" /></span>
										<h3>Actividades deportivas</h3>
										<p>Inscribete y libera tu actividad deportiva o para formar parte de un equipo que represente al tecnologico.</p>
										<a href="generic.html" class="button primary">darse de alta</a>
									</li>
									<li>
										<span class="image"><img src="images/pasantias.jpg" alt="pasantias" /></span>
										<h3>Pasantias con profesores</h3>
										<p>Recibe pasantias con un profesor de tu eleccion.</p>
										<a href="generic.html" class="button primary">buscar profesores</a>
									</li>
								</ul>
								
							</section>

						<!-- Second Section -->
							<section id="second" class="main special">
								<header class="major">
									<h2>Buscar Profesores</h2>
						<p><input type="text" name="txt" placeholder="ingresa el nombre de un profesor" id="cboBusqueda">
						<div id="resultados">
						</div>
						</p>
								</header>
								<ul class="statistics">
									<li class="style1">
										<span class="icon solid fa-code-branch"></span>
										<strong>5</strong> Tecnologicos Asociados
									</li>
									<li class="style2">
										<span class="icon fa-folder-open"></span>
										<strong>173</strong> Entradas
									</li>
									<li class="style3">
										<span class="icon solid fa-signal"></span>
										<strong>32</strong> Profesores Asociados
									</li>
									<li class="style4">
										<span class="icon solid fa-laptop"></span>
										<strong>1,263</strong> Usuarios
									</li>
									<li class="style5">
										<span class="icon fa-gem"></span>
										<strong>38</strong> Personas Remuneradas
									</li>
								</ul>
								<p><h2>profesor destacado del semeste anterior:</h2></p>
								<p><h3>Aníbal Roberto Saucedo Rosales</h3></p>
								<div class="star-rating">
									Aprendizaje:
  <span class="star" data-rating="1">&#9733;</span>
  <span class="star" data-rating="2">&#9733;</span>
  <span class="star" data-rating="3">&#9733;</span>
  <span class="star" data-rating="4">&#9733;</span>
  <span class="star" data-rating="5">&#9733;</span>
</div>
<div class="star-rating">
									Dificultad:
  <span class="star" data-rating="1">&#9733;</span>
  <span class="star" data-rating="2">&#9733;</span>
  <span class="star" data-rating="3">&#9733;</span>
  <span class="star" data-rating="4">&#9733;</span>
  <span class="star" data-rating="5">&#9734;</span>
</div>
<div class="star-rating">
									Recursar:
  <span class="star" data-rating="1">&#9733;</span>
  <span class="star" data-rating="2">&#9733;</span>
  <span class="star" data-rating="3">&#9733;</span>
  <span class="star" data-rating="4">&#9734;</span>
  <span class="star" data-rating="5">&#9734;</span>
</div>
								
							</section>

						<!-- Get Started -->
							<section id="cta" class="main special">
								<header class="major">
									<h2>Unete a nosotros</h2>
									<p>registrate y sé parte de el todos los estudiantes que ayudan a enriquecer esta pagina con su apoyo.</p>
								</header>
								<footer class="major">
									<ul class="actions special">
										<li><a href="generic.html" class="button primary">Registrarse</a></li>
										<li><a href="generic.html" class="button">Iniciar sesion</a></li>
									</ul>
								</footer>
							</section>

					</div>

				<!-- Footer -->
					<footer id="footer">
						<section>
							<h2>Esta pagina NO tiene fines de lucro</h2>
							<p>Toda la ganancia de la pagina va destinada al mantenimiento de esta y financiar el servidor, los profesores que imparten pasantias tienen compensaciones remuneradas por su tiempo.</p>
						</section>
						<section>
							<h2>Contacto</h2>
							<dl class="alt">
								<dt>numero</dt>
								<dd>(618)322-58-11</dd>
								<dt>Email</dt>
								<dd><a href="#">monkys@gmail.com</a></dd>
							</dl>
							<ul class="icons">
								<li><a href="#" class="icon brands fa-instagram alt"><span class="label">Instagram</span></a></li>
								<li><a href="#" class="icon brands fa-github alt"><span class="label">GitHub</span></a></li>
							</ul>
						</section>
					</footer>

			</div>

		<!-- Scripts -->
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/jquery.scrollex.min.js"></script>
			<script src="assets/js/jquery.scrolly.min.js"></script>
			<script src="assets/js/browser.min.js"></script>
			<script src="assets/js/breakpoints.min.js"></script>
			<script src="assets/js/util.js"></script>
			<script src="assets/js/main.js"></script>

	</body>
</html>