$(document).ready(function () {
  leer();

  $("#form").on("submit", function (e) {
    e.preventDefault();
    let id = $("#id").val();
    let action = id ? "update" : "create";
    $.post("api.php", {
      action: action,
      id: id,
      nombre: $("#nombre").val(),
      celular: $("#celular").val(),
      correo: $("#correo").val(),
      genero: $("input[name='genero']:checked").val(),
      pais: $("#pais").val(),
      ciudad: $("#ciudad").val()
    }, function (res) {
      alert(res);
      $("#form")[0].reset();
      $("#id").val('');
      leer();
    });
  });

  function leer() {
    $.post("api.php", { action: "read" }, function (data) {
      let registros = JSON.parse(data || "[]");
      let filas = "";
      registros.forEach(r => {
        filas += `
          <tr>
            <td>${r.id}</td>
            <td>${r.nombre_completo}</td>
            <td>${r.celular}</td>
            <td>${r.correo}</td>
            <td>${r.genero}</td>
            <td>${r.pais}</td>
            <td>${r.ciudad}</td>
            <td>
               <button onclick='editar(${JSON.stringify(r)})'>Editar</button>
      <button onclick="eliminar(${r.id})">Eliminar</button>
            </td>
          </tr>`;
      });
      $("#tabla tbody").html(filas);
    });
  }

  window.eliminar = function (id) {
    if (confirm("¿Eliminar este registro?")) {
      $.post("api.php", { action: "delete", id: id }, function (res) {
        alert(res);
        leer();
      });
    }
  }

 window.editar = function (r) {
  $("#id").val(r.id);
  $("#nombre").val(r.nombre_completo);
  $("#celular").val(r.celular);
  $("#correo").val(r.correo);
  $("input[name='genero'][value='" + r.genero + "']").prop("checked", true);
  $("#pais").val(r.pais);
  $("#ciudad").val(r.ciudad);
}

  function escapeQuotes(str) {
    if (str === null || str === undefined) return '';
    return String(str).replace(/'/g, "\\'").replace(/`/g, "\\`");
  }
});