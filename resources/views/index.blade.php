<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Biblioteca UTA - API</title>
    <style>
        /* CSS 100% OFFLINE */
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; margin: 0; padding: 20px; color: #333; }
        .container { max-width: 1000px; margin: auto; }
        .header { background-color: #800000; color: white; padding: 15px; text-align: center; border-radius: 8px 8px 0 0; }
        .card { background: white; padding: 20px; margin-bottom: 20px; border-radius: 0 0 8px 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .flex-between { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f8f9fa; color: #800000; }
        
        .btn { padding: 8px 12px; border: none; border-radius: 4px; cursor: pointer; color: white; font-weight: bold; margin-right: 5px; }
        .btn-add { background-color: #28a745; }
        .btn-edit { background-color: #ffc107; color: black; } /* Color para Editar */
        .btn-delete { background-color: #dc3545; }
        .btn-refresh { background-color: #0d6efd; }
        
        /* Modales */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; }
        .modal-content { background: white; padding: 20px; border-radius: 8px; width: 400px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .form-group input[readonly] { background-color: #e9ecef; cursor: not-allowed; }
        .btn-close { background: #6c757d; margin-right: 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Gestión de Biblioteca (Consumo de API)</h1>
    </div>

    <div class="card">
        <div class="flex-between">
            <h2>Autores</h2>
            <div>
                <button class="btn btn-refresh" onclick="cargarAutores()">Actualizar</button>
                <button class="btn btn-add" onclick="abrirModalNuevoAutor()">+ Nuevo Autor</button>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Cédula</th>
                    <th>Nombre Completo</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tablaAutores">
                <tr><td colspan="4">Cargando datos de la API...</td></tr>
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="flex-between">
            <h2>Libros</h2>
            <div>
                <button class="btn btn-refresh" onclick="cargarLibros()">Actualizar</button>
                <button class="btn btn-add" onclick="abrirModalNuevoLibro()">+ Nuevo Libro</button>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Autor (Cédula)</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tablaLibros">
                <tr><td colspan="3">Cargando datos de la API...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div id="modalAutor" class="modal">
    <div class="modal-content">
        <h3 id="tituloModalAutor">Registrar Autor</h3>
        <form id="formAutor" onsubmit="guardarAutor(event)">
            <input type="hidden" id="modoAutor" value="new">
            
            <div class="form-group"><label>Cédula</label><input type="text" id="cedula" required maxlength="10"></div>
            <div class="form-group"><label>Nombre</label><input type="text" id="nombre" required></div>
            <div class="form-group"><label>Apellido</label><input type="text" id="apellido" required></div>
            <div class="form-group"><label>Correo</label><input type="email" id="correo" required></div>
            <div style="text-align: right;">
                <button type="button" class="btn btn-close" onclick="cerrarModal('modalAutor')">Cancelar</button>
                <button type="submit" class="btn btn-add">Guardar</button>
            </div>
        </form>
    </div>
</div>

<div id="modalLibro" class="modal">
    <div class="modal-content">
        <h3 id="tituloModalLibro">Registrar Libro</h3>
        <form id="formLibro" onsubmit="guardarLibro(event)">
            <input type="hidden" id="modoLibro" value="new">
            <input type="hidden" id="libroId" value="">
            
            <div class="form-group"><label>Título</label><input type="text" id="titulo" required></div>
            <div class="form-group">
                <label>Autor</label>
                <select id="selectAutor" required>
                    <option value="">Seleccione autor...</option>
                </select>
            </div>
            <div style="text-align: right;">
                <button type="button" class="btn btn-close" onclick="cerrarModal('modalLibro')">Cancelar</button>
                <button type="submit" class="btn btn-add">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Variables globales para almacenar datos y validar
    let listaLibrosGlobal = [];

    // --- LÓGICA DE INTERFAZ BÁSICA ---
    function abrirModal(id) { document.getElementById(id).style.display = 'flex'; }
    function cerrarModal(id) { document.getElementById(id).style.display = 'none'; }

    // --- FUNCIONES PREPARATORIAS PARA MODALES (NUEVO vs EDITAR) ---
    function abrirModalNuevoAutor() {
        document.getElementById('formAutor').reset();
        document.getElementById('modoAutor').value = 'new';
        document.getElementById('cedula').readOnly = false; // Se puede escribir la cédula
        document.getElementById('tituloModalAutor').innerText = 'Registrar Autor';
        abrirModal('modalAutor');
    }

    function editarAutor(cedula, nombre, apellido, correo) {
        document.getElementById('modoAutor').value = 'edit';
        document.getElementById('cedula').value = cedula;
        document.getElementById('cedula').readOnly = true; // Bloqueamos la cédula para no dañar la PK
        document.getElementById('nombre').value = nombre;
        document.getElementById('apellido').value = apellido;
        document.getElementById('correo').value = correo;
        document.getElementById('tituloModalAutor').innerText = 'Editar Autor';
        abrirModal('modalAutor');
    }

    function abrirModalNuevoLibro() {
        document.getElementById('formLibro').reset();
        document.getElementById('modoLibro').value = 'new';
        document.getElementById('tituloModalLibro').innerText = 'Registrar Libro';
        abrirModal('modalLibro');
    }

    function editarLibro(id, titulo, autor) {
        document.getElementById('modoLibro').value = 'edit';
        document.getElementById('libroId').value = id;
        document.getElementById('titulo').value = titulo;
        document.getElementById('selectAutor').value = autor;
        document.getElementById('tituloModalLibro').innerText = 'Editar Libro';
        abrirModal('modalLibro');
    }

    // --- CONSUMO DE API (FETCH) ---

    // 1. Cargar Autores (GET)
    async function cargarAutores() {
        try {
            let res = await fetch('/api/autores');
            let autores = await res.json();
            
            let htmlTabla = '';
            let htmlSelect = '<option value="">Seleccione autor...</option>';
            
            autores.forEach(a => {
                htmlTabla += `
                    <tr>
                        <td>${a.cedula}</td>
                        <td>${a.nombre} ${a.apellido}</td>
                        <td>${a.correo}</td>
                        <td>
                            <button class="btn btn-edit" onclick="editarAutor('${a.cedula}', '${a.nombre}', '${a.apellido}', '${a.correo}')">Editar</button>
                            <button class="btn btn-delete" onclick="eliminarAutor('${a.cedula}')">Eliminar</button>
                        </td>
                    </tr>`;
                htmlSelect += `<option value="${a.cedula}">${a.nombre} ${a.apellido}</option>`;
            });

            document.getElementById('tablaAutores').innerHTML = htmlTabla;
            document.getElementById('selectAutor').innerHTML = htmlSelect;
        } catch (error) {
            console.error("Error al cargar autores:", error);
        }
    }

    // 2. Guardar/Editar Autor (POST / PUT)
    async function guardarAutor(event) {
        event.preventDefault();
        
        let modo = document.getElementById('modoAutor').value;
        let cedula = document.getElementById('cedula').value;
        
        let datos = {
            cedula: cedula,
            nombre: document.getElementById('nombre').value,
            apellido: document.getElementById('apellido').value,
            correo: document.getElementById('correo').value
        };

        // Si es "new" va a /api/autores (POST). Si es "edit" va a /api/autores/{cedula} (PUT)
        let url = modo === 'new' ? '/api/autores' : `/api/autores/${cedula}`;
        let metodo = modo === 'new' ? 'POST' : 'PUT';

        let res = await fetch(url, {
            method: metodo,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(datos)
        });

        if (res.ok) {
            alert(modo === 'new' ? 'Autor guardado con éxito' : 'Autor actualizado con éxito');
            cerrarModal('modalAutor');
            cargarAutores();
        } else {
            alert('Error al procesar. Verifica los datos o que la cédula no esté repetida.');
        }
    }

    // 3. Eliminar Autor (DELETE) con Validación de Libros
    async function eliminarAutor(cedula) {
        // VERIFICACIÓN: ¿Este autor tiene libros?
        let tieneLibros = listaLibrosGlobal.some(libro => libro.autor === cedula);
        
        if (tieneLibros) {
            alert("⚠️ ACCIÓN DENEGADA: No puedes eliminar este autor porque tiene libros registrados a su nombre.");
            return; // Detenemos la función aquí
        }

        if (!confirm('¿Seguro que deseas eliminar este autor de forma permanente?')) return;
        
        let res = await fetch(`/api/autores/${cedula}`, { method: 'DELETE' });
        if (res.ok) {
            cargarAutores();
        }
    }

    // 4. Cargar Libros (GET)
    async function cargarLibros() {
        try {
            let res = await fetch('/api/libros');
            let libros = await res.json();
            
            // Guardamos los libros en la variable global para que eliminarAutor() pueda validarlos
            listaLibrosGlobal = libros; 
            
            let htmlTabla = '';
            libros.forEach(l => {
                htmlTabla += `
                    <tr>
                        <td>${l.titulo}</td>
                        <td>${l.autor}</td>
                        <td>
                            <button class="btn btn-edit" onclick="editarLibro(${l.id}, '${l.titulo}', '${l.autor}')">Editar</button>
                            <button class="btn btn-delete" onclick="eliminarLibro(${l.id})">Eliminar</button>
                        </td>
                    </tr>`;
            });

            document.getElementById('tablaLibros').innerHTML = htmlTabla;
        } catch (error) {
            console.error("Error al cargar libros:", error);
        }
    }

    // 5. Guardar/Editar Libro (POST / PUT)
    async function guardarLibro(event) {
        event.preventDefault();
        
        let modo = document.getElementById('modoLibro').value;
        let id = document.getElementById('libroId').value;

        let datos = {
            titulo: document.getElementById('titulo').value,
            autor: document.getElementById('selectAutor').value
        };

        let url = modo === 'new' ? '/api/libros' : `/api/libros/${id}`;
        let metodo = modo === 'new' ? 'POST' : 'PUT';

        let res = await fetch(url, {
            method: metodo,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(datos)
        });

        if (res.ok) {
            alert(modo === 'new' ? 'Libro guardado con éxito' : 'Libro actualizado con éxito');
            cerrarModal('modalLibro');
            cargarLibros();
        } else {
            alert('Error al guardar el libro.');
        }
    }

    // 6. Eliminar Libro (DELETE)
    async function eliminarLibro(id) {
        if (!confirm("¿Eliminar este libro de la base de datos?")) return;
        
        let res = await fetch(`/api/libros/${id}`, { method: 'DELETE' });
        if (res.ok) {
            cargarLibros();
        }
    }

    // Iniciar el sistema cuando cargue la página
    window.onload = () => {
        cargarAutores();
        cargarLibros();
    };
</script>

</body>
</html>