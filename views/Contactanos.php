<style>
/* -------- CONTACT SECTION -------- */
.contact {
	max-width: 900px;
	margin: 0 auto;
	padding: 50px 30px;
	background: #ffffff;
	border-radius: 18px;
	border: 1px solid #e5e7eb;
	box-shadow: 0 6px 20px rgba(0,0,0,0.05);
	font-family: "Segoe UI", Roboto, sans-serif;
}

/* Header */
.contact-header {
	text-align: center;
	margin-bottom: 45px;
}

.contact-header h1 {
	font-size: 2.2rem;
	color: #1f2937; /* Gris oscuro */
	font-weight: 700;
	margin-bottom: 10px;
}

.contact-header p {
	font-size: 1.05rem;
	color: #4b5563; /* Gris neutral */
}

/* -------- PROFILE CARD -------- */
.profile {
	display: flex;
	justify-content: center;
	margin-bottom: 35px;
}

.profile-card {
	background: #f9fafb;
	border: 1px solid #e5e7eb;
	padding: 32px 36px;
	border-radius: 14px;
	max-width: 600px;
	width: 100%;
	box-shadow: 0 3px 12px rgba(0,0,0,0.04);
	text-align: center;
}

.profile-info h2 {
	font-size: 1.8rem;
	color: #1f2937;
	margin-bottom: 6px;
	font-weight: 600;
}

.profile-info .role {
	font-size: 1rem;
	font-weight: 500;
	color: #6b7280; /* Gris medio */
	margin-bottom: 6px;
}

.profile-info .university {
	font-size: 0.95rem;
	color: #6b7280;
	margin-bottom: 22px;
}

/* Contact Info */
.contact-info p {
	font-size: 1rem;
	margin: 6px 0;
	color: #374151;
}

.contact-info a {
	color: #111827; /* Casi negro */
	font-weight: 600;
	text-decoration: none;
}

.contact-info a:hover {
	text-decoration: underline;
}

/* -------- ACTION BUTTONS -------- */
.contact-actions {
	display: flex;
	justify-content: center;
	gap: 16px;
	margin-top: 25px;
}

/* Botón base */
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

/* Botón primario (neutral oscuro) */
.btn.primary {
	background: #1f2937;
	color: #fff;
	border-color: #111827;
}

.btn.primary:hover {
	background: #111827;
}

/* Botón secundario neutral */
.btn.secondary {
	background: #f3f4f6;
	color: #1f2937;
	border-color: #d1d5db;
}

.btn.secondary:hover {
	background: #e5e7eb;
}
</style>

<section class="contact">
	<header class="contact-header">
		<h1>Contacto</h1>
		<p>¿Tienes dudas o necesitas soporte? Estoy aquí para ayudarte.</p>
	</header>

	<div class="profile">
		<div class="profile-card">
			<div class="profile-info">
				<h2>Alex Guachi</h2>
				<p class="role">Estudiante de Ingeniería en Software</p>
				<p class="university">Universidad Técnica de Ambato — 4to semestre</p>

				<div class="contact-info">
					<p><strong>Correo:</strong> <a href="mailto:alex@gmail.com">alex@gmail.com</a></p>
					<p><strong>GitHub:</strong> <a href="https://github.com/A1EXF6A" target="_blank" rel="noopener">A1EXF6A</a></p>
				</div>
			</div>
		</div>
	</div>

	<div class="contact-actions">
		<a href="mailto:alex@gmail.com" class="btn primary">Escríbeme por correo</a>
		<a href="https://github.com/A1EXF6A" target="_blank" rel="noopener" class="btn secondary">Ver perfil en GitHub</a>
	</div>
</section>
