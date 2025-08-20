<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" href="Styleartes.css">
</head>
<body>
<header>
	<img src="imagenes/olivos_sf.png">
	<br>
	<img src="imagenes/portada.jpg">
	<br>
	<br>
	<h1>Olivos</h1>
	<br>
	<h3>Restaurante familiar</h3>
	<footer>
		<p>
			Domicilio: Ave.Mexico#234, colonia centro
			Telefono: 322 345 67 54
			Email:losolivos@gmail.com <br><br>
		</p>
	</footer>
</header>
<section>
	<nav>
		<ul>
			<li><a href="/index">index</a></li>
			<li><a href="/autenticacion">autenticacion</a></li>
			<li><a href="/productos">productos</a></li>
			<li><a href="/galeria">galeria</a></li>
			<li><a href="/proveedores">proveedores</a></li>
		</ul>

	</nav>
</section>
<section>
	@yield('contenidos')
	@yield('proveedor')
	@yield('inicio')
	@yield('autenticacion')
</section>
</body>
</html>