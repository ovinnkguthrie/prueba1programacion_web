<?php
session_start();

// Cabeceras Anti-Caché para obligar al navegador a verificar la sesión activa
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Sistema de Rifa</title>
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css">
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
        .dashboard-card { height: 100%; }
        .dashboard-card h2 { margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        form { display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; }
        .btn-danger { display: inline-block; background: #dc3545; text-decoration: none; color: white; padding: 8px 15px; border-radius: 4px; font-size: 14px; }
        .table-responsive { margin-top: 10px; }
        .img-link { color: #2563eb; text-decoration: none; font-weight: bold; }
        @media (max-width: 700px) {
            body { padding: 12px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark rounded-2 mb-4 px-3">
    <a class="navbar-brand" href="panel.php">Sistema de Rifa</a>
    <div class="navbar-nav me-auto flex-row flex-wrap gap-2">
        <a class="nav-link" href="rifa.php">Reserva</a>
        <a class="nav-link" href="buscar.php">Buscar</a>
        <a class="nav-link" href="subir_comprobante.php">Subir comprobante</a>
        <a class="nav-link" href="archivos.php">Archivos</a>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="navbar-text"><?= htmlspecialchars($_SESSION['usuario'], ENT_QUOTES, 'UTF-8') ?></span>
        <a class="btn btn-outline-light btn-sm" href="salir.php">Salir</a>
    </div>
</nav>

<div class="container-fluid px-0">
  <div class="row g-4">
    <!-- SECCIÓN DE PARTICIPANTES -->
    <div class="col-12 col-lg-6">
      <section class="card dashboard-card">
       <div class="card-body">
        <h2 class="h3">Participantes</h2>
        <form id="formParticipante">
            <input class="form-control" type="text" id="nombrePart" placeholder="Nombre" required>
            <input class="form-control" type="text" id="apellidoPart" placeholder="Apellido" required>
            <input class="form-control" type="number" id="numeroRifaPart" placeholder="Número de rifa" min="1" required>
            <input class="form-control" type="text" id="dniPart" placeholder="DNI / Cédula" required>
            
            <label class="form-label mb-0" for="comprobantePart">Comprobante de Pago (Opcional):</label>
            <input class="form-control" type="file" id="comprobantePart" accept="image/*,.pdf">
            
            <button class="btn btn-success" type="submit">Registrar Participante</button>
        </form>

        <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>N.º Rifa</th>
                    <th>DNI</th>
                    <th>Comprobante</th>
                </tr>
            </thead>
            <tbody id="tablaParticipantes">
                <!-- Carga dinámica -->
            </tbody>
        </table>
        </div>
       </div>
      </section>
    </div>

    <!-- SECCIÓN DE PREMIOS -->
    <div class="col-12 col-lg-6">
      <section class="card dashboard-card">
       <div class="card-body">
        <h2 class="h3">Premios</h2>
        <form id="formPremio">
            <input class="form-control" type="text" id="nombrePremio" placeholder="Nombre del premio" required>
            <input class="form-control" type="text" id="descPremio" placeholder="Descripción corta">
            <button class="btn btn-success" type="submit">Registrar Premio</button>
        </form>

        <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Premio</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody id="tablaPremios">
                <!-- Carga dinámica -->
            </tbody>
        </table>
        </div>
       </div>
      </section>
    </div>
  </div>
</div>

<script>
const URL_API = 'http://localhost/pruebaphp1/api';

function escaparHTML(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, caracter => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[caracter]);
}

// Cargar Participantes desde la API
async function cargarParticipantes() {
    try {
        const res = await fetch(`${URL_API}/participantes.php`);
        const datos = await res.json();
        const tbody = document.getElementById('tablaParticipantes');
        tbody.innerHTML = '';
        
        datos.forEach(p => {
            const linkComprobante = p.comprobante 
                ? `<a href="comprobantes/${encodeURIComponent(p.comprobante)}" target="_blank" rel="noopener" class="img-link">Ver archivo</a>`
                : '<span style="color:#aaa;">Sin archivo</span>';

            tbody.innerHTML += `
                <tr>
                    <td>${escaparHTML(p.id)}</td>
                    <td>${escaparHTML(p.nombre)}</td>
                    <td>${escaparHTML(p.apellido || '-')}</td>
                    <td>${escaparHTML(p.numero_rifa ?? '-')}</td>
                    <td>${escaparHTML(p.dni || '-')}</td>
                    <td>${linkComprobante}</td>
                </tr>`;
        });
    } catch (e) {
        console.error("Error al cargar participantes", e);
    }
}

// Cargar Premios desde la API
async function cargarPremios() {
    try {
        const res = await fetch(`${URL_API}/premios.php`);
        const datos = await res.json();
        const tbody = document.getElementById('tablaPremios');
        tbody.innerHTML = '';
        
        datos.forEach(p => {
            tbody.innerHTML += `
                <tr>
                    <td>${escaparHTML(p.id)}</td>
                    <td>${escaparHTML(p.nombre_premio)}</td>
                    <td>${escaparHTML(p.descripcion || '-')}</td>
                    <td>${escaparHTML(p.estado || '-')}</td>
                </tr>`;
        });
    } catch (e) {
        console.error("Error al cargar premios", e);
    }
}

// Registrar Participante y subir comprobante a la raíz
document.getElementById('formParticipante').addEventListener('submit', async (e) => {
    e.preventDefault();
    const nombre = document.getElementById('nombrePart').value;
    const apellido = document.getElementById('apellidoPart').value;
    const numero_rifa = document.getElementById('numeroRifaPart').value;
    const dni = document.getElementById('dniPart').value;
    const fileInput = document.getElementById('comprobantePart');

    let nombreComprobante = "";

    if (fileInput.files.length > 0) {
        const formData = new FormData();
        formData.append('comprobante', fileInput.files[0]);

        try {
            const uploadRes = await fetch('subir_comprobante.php', {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: formData
            });
            const uploadData = await uploadRes.json();

            if (uploadRes.ok) {
                nombreComprobante = uploadData.comprobante;
            } else {
                alert(uploadData.error || 'Error al subir el comprobante.');
                return;
            }
        } catch (err) {
            alert('Error de conexión al subir la imagen.');
            return;
        }
    }

    const registroRes = await fetch(`${URL_API}/participantes.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ nombre, apellido, numero_rifa: Number(numero_rifa), dni, comprobante: nombreComprobante })
    });

    const registroData = await registroRes.json();
    if (!registroRes.ok) {
        alert(registroData.message || 'No fue posible registrar al participante.');
        return;
    }

    document.getElementById('formParticipante').reset();
    cargarParticipantes();
});

// Registrar Premio
document.getElementById('formPremio').addEventListener('submit', async (e) => {
    e.preventDefault();
    const nombre_premio = document.getElementById('nombrePremio').value;
    const descripcion = document.getElementById('descPremio').value;

    const registroRes = await fetch(`${URL_API}/premios.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ nombre_premio, descripcion })
    });

    const registroData = await registroRes.json();
    if (!registroRes.ok) {
        alert(registroData.message || 'No fue posible registrar el premio.');
        return;
    }

    document.getElementById('formPremio').reset();
    cargarPremios();
});

// Inicializar tablas
cargarParticipantes();
cargarPremios();
</script>

</body>
</html>
