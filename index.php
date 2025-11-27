<?php
include("agregarTarea.php");
?>
<!doctype html>
<html lang="en">

<head>
  <title>Christopher Aguilar Sánchez</title>
  <!-- Required meta tags -->
  <meta charset="utf-8" />
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1, shrink-to-fit=no" />

  <!-- Bootstrap CSS v5.2.1 -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
    crossorigin="anonymous" />
  <style>
    .subrayado {
      text-decoration: line-through;
    }
  </style>
</head>

<body>
  <header>
    <!-- place navbar here -->
  </header>

  <main class="container">
    <br>
    <div class="card">
      <div class="card-header">Lista de tareas (To Do List)</div>
      <div class="card-body">


        <div class="mb-3">
          <form action="" method="POST">
            <label for="tarea" class="form-label">Tarea:</label>
            <input
              type="text"
              class="form-control"
              name="tarea"
              id="tarea"
              aria-describedby="helpId"
              placeholder="Escriba su tarea" />
            <br>
            <input
              name="agregar_tarea"
              id="agregar_tarea"
              class="btn btn-primary"
              type="submit"
              value="Agregar tarea" />

            <!-- <small id="helpId" class="form-text text-muted">Help text</small> -->
          </form>
        </div>

        <ul class="list-group">

          <?php foreach ($registros as $registro) { ?>

            <li class="list-group-item">
              <input type="hidden" name="id" style="visibility: hidden;" value="<?php echo $registro['id']; ?>">

              <input
                type="checkbox"
                class="form-check-input float-start chkToggle"
                data-id="<?php echo $registro['id']; ?>"
                <?php echo ($registro['completado'] == 1) ? 'checked' : ''; ?> />
              &nbsp; <span class="float-start <?php echo ($registro['completado'] == 1) ? 'subrayado' : ''; ?>">&nbsp;<?php echo $registro['tarea']; ?></span>

              <h6 class="float-start">
                &nbsp; <a href="#" class="btnEliminar" data-id="<?php echo $registro['id']; ?>">
                  <span class="badge bg-danger"> x </span>
                </a>
              </h6>
            </li>

          <?php } ?>
        </ul>

      </div>
      <div class="card-footer text-muted"></div>
    </div>
  </main>

  <footer>
    <!-- place footer here -->
  </footer>
  <!-- Bootstrap JavaScript Libraries -->
  <script
    src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>

  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
    integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
    crossorigin="anonymous"></script>

  <script>
    document.querySelectorAll(".chkToggle").forEach(chk => {
      chk.addEventListener("change", function() {
        const id = this.dataset.id;
        const estado = this.checked ? 1 : 0;
        const checkbox = this;
        const texto = this.parentNode.querySelector("span");

        fetch("actualizarEstado.php", {
            method: "POST",
            headers: {
              "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `id=${id}&estado=${estado}`
          })
          .then(res => res.text())
          .then(data => {
            if (data === "ok") {
              // toggle estilo tachado
              if (estado == 1) {
                texto.classList.add("subrayado");
              } else {
                texto.classList.remove("subrayado");
              }
            } else {
              alert("Error al actualizar");
              checkbox.checked = !checkbox.checked; // revertir
            }
          })
          .catch(() => {
            alert("Error de conexión");
            checkbox.checked = !checkbox.checked;
          });
      });
    });
  </script>

  <script>
    document.querySelectorAll(".btnEliminar").forEach(btn => {
      btn.addEventListener("click", function(e) {
        e.preventDefault();

        const id = this.dataset.id;
        const item = this.closest("li"); // <li> que queremos eliminar

        if (!confirm("¿Desea eliminar esta tarea?")) return;

        fetch("eliminarTarea.php", {
            method: "POST",
            headers: {
              "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `id=${id}`
          })
          .then(res => res.text())
          .then(data => {
            if (data === "ok") {
              item.remove(); // eliminar visualmente
            } else {
              alert("Error al eliminar la tarea");
            }
          })
          .catch(() => {
            alert("Error de conexión");
          });
      });
    });
  </script>


</body>

</html>