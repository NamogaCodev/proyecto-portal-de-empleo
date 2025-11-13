document.addEventListener("DOMContentLoaded", async function() {
    const contenedor = document.getElementById("contenido");
    const modalContainer = document.getElementById("modal-contenedor");

    //Cargo JSON con fetch
    async function cargarJSON(ruta) {
        const res = await fetch(ruta);
        return await res.json();
    }

    //Cargo plantilla HTML
    async function cargarPlantilla(ruta) {
        const res = await fetch(ruta);
        return await res.text();
    }

    //Cargo la cabecera
    function generarCabecera(thead, columnas) {
        thead.innerHTML = "";
        for (const c of columnas) {
            const th = document.createElement("th");
            th.textContent = c.charAt(0).toUpperCase() + c.slice(1);
            thead.appendChild(th);
        }
    }

    //Cargo filas
    function generarFila(alumno, columnas) {
        const fila = document.createElement("tr");
        fila.dataset.id = alumno.id;
        for (const c of columnas) {
            const td = document.createElement("td");
            let valor = alumno[c.toLowerCase()];

            if (valor === null || valor === undefined) {
            valor = "";
            }

            td.textContent = valor;
            fila.appendChild(td);
        }
        return fila;
    }

    //Cargo el <th> "Acciones" y los botones en cada fila

    function generarAcciones(thead, tbody) {
        // Añado "Acciones" una sola vez
        if (!thead.querySelector("th:last-child") || thead.querySelector("th:last-child").textContent !== "Acciones") {
            const thAcciones = document.createElement("th");
            thAcciones.textContent = "Acciones";
            thead.appendChild(thAcciones);
        }

        // Añado los botones solo a las filas que aún no los tengan
        tbody.querySelectorAll("tr").forEach(fila => {
            if (!fila.querySelector("td:last-child button")) {
                agregarAccionesAFila(fila);
            }
        });
    }

    function agregarAccionesAFila(fila) {
        const id = fila.dataset.id;
        const td = document.createElement("td");

        const acciones = [
            { clase: "ver", texto: "Ver", handler: mostrarModalVer },
            { clase: "editar", texto: "Editar", handler: mostrarModalEditar },
            { clase: "borrar", texto: "X", handler: mostrarModalBorrar },
        ];

        acciones.forEach(a => {
            const btn = document.createElement("button");
            btn.textContent = a.texto;
            btn.classList.add(a.clase);
            btn.dataset.id = id;
            btn.addEventListener("click", () => a.handler(btn.dataset.id));
            td.appendChild(btn);
        });

        fila.appendChild(td);
    }


    //Muestro tabla
    async function mostrarTabla() {
        contenedor.innerHTML = await cargarPlantilla("templates/tabla.html");
        
        const tbody = document.getElementById("tabla-alumnos-body");
        const thead = document.getElementById("tabla-alumnos-head");
        const btnCrear = document.getElementById("btn-crear");
        const btnCargaMasiva = document.getElementById("btn-carga-masiva");

        const columnas = ["Id", "Nombre", "Apellidos", "Mail"];

        let alumnos = [];
        alumnos = await cargarJSON("data/alumnos.json");

        generarCabecera(thead, columnas);

        tbody.innerHTML = "";
        for (const alumno of alumnos) {
            const fila = generarFila(alumno, columnas);
            tbody.appendChild(fila);
        }

        generarAcciones(thead, tbody);

        btnCrear.addEventListener("click", () => mostrarModalCrear());
        btnCargaMasiva.addEventListener("click", () => mostrarModalCargaMasiva());
    }

    // ================MODAL EDITAR ALUMNO=================

    async function mostrarModalEditar(id){
        modalContainer.innerHTML = await cargarPlantilla("templates/modal-editar.html");
        const form = document.getElementById("form-alumno-editar");

        // Simulamos la carga del alumno desde el JSON
        let alumnoCompleto = await cargarJSON("data/alumnocompleto.json");

        // Limpiamos el formulario
        form.innerHTML = "";

        // Creamos un campo por cada propiedad del JSON
        for (const clave in alumnoCompleto) {
            valor = alumnoCompleto[clave];

            const label = document.createElement("label");
            label.textContent = clave.charAt(0).toUpperCase() + clave.slice(1);
            label.htmlFor = "campo-"+clave;

            const input = document.createElement("input");
            input.type = "text";
            input.id = "campo-"+clave;
            input.value = valor;

            if (clave === "id") {
                input.disabled = true;
            }

            // Para la foto:            
            if (clave === "foto") {
                input.type = "file";
                input.id = "campo-"+clave;
                form.appendChild(label);
            }

            // Para el CV:
            if (clave === "cv") {
                input.type = "file";
                input.id = "campo-"+clave;
                form.appendChild(label);
            }

            form.appendChild(label);
            form.appendChild(input);
            form.appendChild(document.createElement("br"));
        }

        // Cerrar modal
        document.getElementById("cerrar-modal").addEventListener("click", () => {
            modalContainer.innerHTML = "";
        });
        // Guardar cambios de alumno
        document.getElementById("guardar-modal").addEventListener("click", () => {
            fetch("data/alumnocompleto.json")
                .then((res) => res.json())
                .then((res) => {
                    const respuesta = {
                        success: true,
                        message: "Alumno actualizado correctamente",
                        alumno: res
                    };

                    const fila = document.querySelector("tr[data-id='"+id +"']");

                    if (respuesta.success) {
                        // Actualizamos la fila en la tabla con los nuevos datos
                        const celdas = fila.querySelectorAll("td");
                        celdas[0].textContent = res.id;
                        celdas[1].textContent = res.nombre;
                        celdas[2].textContent = res.apellidos;
                        celdas[3].textContent = res.mail;

                        // Cerramos el modal
                        modalContainer.innerHTML = "";
                    } else {
                        alert("Error al actualizar el alumno");
                    }
                })
                .catch((err) => console.error("Error al guardar alumno:", err));
        });
    }

    // ================MODAL SOLO VER=================

    async function mostrarModalVer(id) {
        modalContainer.innerHTML = await cargarPlantilla("templates/modal-ver.html");
        const form = document.getElementById("form-alumno-ver");

        // Simulamos la carga del alumno desde el JSON
        let alumnoCompleto = await cargarJSON("data/alumnocompleto.json?id="+id);

        // Si quiero reflejar el ID clicado:
        //alumnoCompleto.id = Number(id);

        // Limpiamos el formulario
        form.innerHTML = "";

        // Creamos un campo por cada propiedad del JSON
        for (const clave in alumnoCompleto) {
            valor = alumnoCompleto[clave];

            const label = document.createElement("label");
            label.textContent = clave.charAt(0).toUpperCase() + clave.slice(1);
            label.htmlFor = "campo-"+clave;

            const input = document.createElement("input");
            input.type = "text";
            input.id = "campo-"+clave;
            input.value = valor;
            input.disabled = true;

            // Para la foto:
            if (clave === "foto") {
                input.type = "file";
                input.id = "campo-"+clave;
                input.disabled = true;
                form.appendChild(label);
            }

            // Para el CV:
            if (clave === "cv") {
                input.type = "file";
                input.id = "campo-"+clave;
                input.disabled = true;
                form.appendChild(label);
            }

            form.appendChild(label);
            form.appendChild(input);
            form.appendChild(document.createElement("br"));
        }

        // Cerrar modal
        document.getElementById("cerrar-modal").addEventListener("click", () => {
            modalContainer.innerHTML = "";
        });
    }

    // ================MODAL CREAR=================

    async function mostrarModalCrear(){
        modalContainer.innerHTML = await cargarPlantilla("templates/modal-crear.html");
        const form = document.getElementById("form-alumno-crear");

        // Simulamos la carga del alumno desde el JSON
        let alumnoCompleto = await cargarJSON("data/alumnocompleto.json");

        // Si quiero reflejar el ID clicado:
        //alumnoCompleto.id = Number(id);

        // Limpiamos el formulario
        form.innerHTML = "";

        // Creamos un campo por cada propiedad del JSON
        for (const clave in alumnoCompleto) {
            valor = alumnoCompleto[clave];

            const label = document.createElement("label");
            label.textContent = clave.charAt(0).toUpperCase() + clave.slice(1);
            label.htmlFor = "campo-"+clave;

            const input = document.createElement("input");
            input.type = "text";
            input.id = "campo-"+clave;

            if (clave === "id") {
                input.disabled = true;
            }

            // Para la foto:            
            if (clave === "foto") {
                input.type = "file";
                input.id = "campo-"+clave;
                form.appendChild(label);
            }

            // Para el CV:
            if (clave === "cv") {
                input.type = "file";
                input.id = "campo-"+clave;
                form.appendChild(label);
            }

            form.appendChild(label);
            form.appendChild(input);
            form.appendChild(document.createElement("br"));
        }
        // Cerrar modal
        document.getElementById("cerrar-modal").addEventListener("click", function() {
            modalContainer.innerHTML = "";
        });

        document.getElementById("crear-modal").addEventListener("click", function() {
            const tbody = document.getElementById("tabla-alumnos-body");
            fetch("data/alumnocreado.json")
                .then((res) => res.json())
                .then((res) => {
                    if (res.success) {
                        columnas = ["Id", "Nombre", "Apellidos", "Mail"]
                        const nuevaFila = generarFila(res.alumno, columnas);
                        agregarAccionesAFila(nuevaFila);
                        tbody.appendChild(nuevaFila);
                    };
                });
            modalContainer.innerHTML = "";
        });
    }
    
    async function mostrarModalBorrar(id){
        modalContainer.innerHTML = await cargarPlantilla("templates/modal-borrar.html");
        document.getElementById("btn-borrar-alumno").addEventListener("click", function() {
            fetch("data/alumnoborrado.json")
                .then((res) => res.json())
                .then((res) => {
                    if (res.respuesta) {
                        const fila = document.querySelector("tr[data-id='"+id+"']");
                        fila.remove();
                    };
                });
            modalContainer.innerHTML = "";
        });
        document.getElementById("btn-noborrar-alumno").addEventListener("click", function() {
            modalContainer.innerHTML = "";
        });
    }

    async function mostrarModalCargaMasiva(id){
        modalContainer.innerHTML = await cargarPlantilla("templates/modal-carga-masiva.html");
        document.getElementById("cargar-modal").addEventListener("click", function() {
            let fichero = document.getElementById("archivo-alumnos");
            fichero.addEventListener("change", function(){
                if (this.files[0].type != "text/csv"){
                    alert("Debe suministrar un csv");
                } else {
                    const lector = new FileReader();
                    lector.onload=function(){
                        const filas = this.result.split("\n");
                        let tamFilas = filas.length;
                        tabla.innerHTML = "";
                        for (let i = 0; i < tamFilas; i++){
                            let tr = document.createElement("tr");
                            let celdas = filas[i].split(",");
                            let tamCeldas = celdas.length;
                            for (let j = 0; j < tamCeldas; j++){
                                let td = document.createElement("td");
                                td.innerHTML = celdas[j];
                                tr.appendChild(td);
                            }
                            tabla.appendChild(tr);
                        }
                    }
                    lector.readAsText(this.files[0]);
                }
            });
        });
        document.getElementById("cerrar-modal").addEventListener("click", function() {
            modalContainer.innerHTML = "";
        });
    }

    mostrarTabla();
});