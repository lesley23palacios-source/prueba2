function guardarNota() {
    $.ajax({
        url: "guardar_nota.php",
        type: "POST",
        data: $("#form_nota").serialize(),
        success: function(respuesta) {
            $("#msg_nota").html("<span class='text-success'> Nota guardada</span>");
        },
        error: function() {
            $("#msg_nota").html("<span class='text-danger'> Error al guardar</span>");
        }
    });
}