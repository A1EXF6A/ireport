<style>
/* ------------------- LANDING SECTION ------------------- */
.landing {
	max-width: 1100px;
	margin: 0 auto;
	padding: 50px 30px;
	font-family: "Segoe UI", Roboto, sans-serif;
	color: #1f2937;
}

/* ------------------- HERO ------------------- */
.hero {
	background: #ffffff;
	border: 1px solid #e5e7eb;
	border-radius: 20px;
	padding: 60px 40px;
	text-align: center;
	box-shadow: 0 6px 20px rgba(0,0,0,0.05);
	margin-bottom: 50px;
}

.hero-content h1 {
	font-size: 2.6rem;
	font-weight: 700;
	color: #111827;
	margin-bottom: 12px;
}

.hero-content .subtitle {
	font-size: 1.15rem;
	color: #4b5563;
	max-width: 700px;
	margin: 0 auto 25px auto;
}

.cta-group {
	margin-top: 25px;
	display: flex;
	justify-content: center;
	gap: 18px;
}

/* ------------------- HIGHLIGHTS ------------------- */
.highlights {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
	gap: 25px;
	margin-top: 40px;
}

.highlights .card {
	background: #f9fafb;
	border: 1px solid #e5e7eb;
	border-radius: 16px;
	padding: 28px;
	box-shadow: 0 3px 12px rgba(0,0,0,0.04);
	transition: 0.2s ease;
}

.highlights .card:hover {
	transform: translateY(-4px);
	box-shadow: 0 5px 18px rgba(0,0,0,0.06);
}

.highlights h3 {
	font-size: 1.3rem;
	margin-bottom: 8px;
	color: #111827;
	font-weight: 600;
}

.highlights p {
	color: #4b5563;
	line-height: 1.55;
	font-size: 0.97rem;
}

/* ------------------- ABOUT ------------------- */
.about {
	margin-top: 60px;
	padding: 40px 35px;
	background: #ffffff;
	border: 1px solid #e5e7eb;
	border-radius: 18px;
	box-shadow: 0 5px 18px rgba(0,0,0,0.05);
}

.about h2 {
	text-align: center;
	color: #111827;
	font-size: 1.9rem;
	font-weight: 700;
	margin-bottom: 20px;
}

.features {
	list-style: none;
	padding: 0;
	max-width: 700px;
	margin: 0 auto;
}

.features li {
	background: #f3f4f6;
	border: 1px solid #e5e7eb;
	padding: 14px 18px;
	border-radius: 12px;
	margin-bottom: 12px;
	font-size: 1rem;
	color: #374151;
	transition: 0.2s;
}

.features li:hover {
	background: #e5e7eb;
}

/* ------------------- BOTONES (ya definidos antes) ------------------- */
.btn {
	padding: 11px 24px;
	border-radius: 10px;
	font-size: 0.95rem;
	font-weight: 600;
	text-decoration: none;
	transition: 0.2s ease;
	display: inline-block;
	border: 1px solid transparent;
}

.btn.primary {
	background: #1f2937;
	color: #fff;
	border-color: #111827;
}

.btn.primary:hover {
	background: #111827;
}

.btn.secondary {
	background: #f3f4f6;
	color: #1f2937;
	border-color: #d1d5db;
}

.btn.secondary:hover {
	background: #e5e7eb;
}
</style>

<section class="landing">

	<!-- HERO -->
	<div class="hero">
		<div class="hero-content">
			<h1>Cuarto Software</h1>
			<p class="subtitle">Soluciones web ágiles, seguras y confiables para impulsar tu negocio.</p>

			<div class="cta-group">
				<a href="?action=Servicios" class="btn primary">Explorar Servicios</a>
				<a href="?action=Contactanos" class="btn secondary">Contactar</a>
			</div>
		</div>
	</div>

	<!-- HIGHLIGHTS -->
	<div class="highlights">
		<div class="card">
			<h3>Desarrollo Profesional</h3>
			<p>
				Aplicaciones PHP integradas con jQuery EasyUI, JasperReports y PDF,
				desarrolladas con buenas prácticas y estándares modernos.
			</p>
		</div>

		<div class="card">
			<h3>Arquitectura Moderna</h3>
			<p>
				Interfaces limpias, responsivas y modulares basadas en una estructura clara
				de modelos, servicios y vistas.
			</p>
		</div>

		<div class="card">
			<h3>Resultados Reales</h3>
			<p>
				Automatización de reportes, eficiencia en el manejo de datos y rendimiento estable
				para escalar sin problemas.
			</p>
		</div>
	</div>

	<!-- ABOUT -->
	<div class="about">
		<h2>¿Qué encontrarás en esta plataforma?</h2>
		<ul class="features">
			<li>Gestión de usuarios con flujos CRUD completos.</li>
			<li>Reportes profesionales listos para descargar.</li>
			<li>Componentes dinámicos basados en EasyUI.</li>
		</ul>
	</div>

</section>
