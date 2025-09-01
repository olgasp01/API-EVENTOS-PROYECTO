<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<?php

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => "http://localhost/apieventos/getclientes.php",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "GET",

));

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
    echo "cURL Error #:" . $err;
    exit(1);
}
$objeto = json_decode($response);

?>
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo">Nuevo Cliente</button>
<table class="table table-striped table-hover" id="tblcliente">
    <thead>
        <th>ID</th>
        <th>NOMBRES</th>
        <th>TELEFONO</th>
        <th>CORREO</th>
        <th>ACCIONES</th>
    </thead>
    <tbody>
        <?php
        foreach ($objeto as $reg) {
        ?>
            <tr>
                <td> <?= $reg->id ?> </td>
                <td> <?= $reg->apellidos . ' ' . $reg->nombres ?> </td>
                <td> <?= $reg->telefono ?> </td>
                <td> <?= $reg->correo ?> </td>
                <td><button type="button" class="btn btn-danger" onclick="Eliminar(<?= $reg->id ?>);"><i class="fa-regular fa-trash-can"></i> </button>
                <button type="button" class="btn btn-primary" onclick="Editar(<?= $reg->id ?>);"><i class="fa-regular fa-pen-to-square"></i> </button></td>
            </tr>
        <?php

        }
        ?>


    </tbody>
    <tfoot>
        <th>ID</th>
        <th>NOMBRES</th>
        <th>TELEFONO</th>
        <th>CORREO</th>
        <th>ACCIONES</th>
    </tfoot>


</table>

<script>
    function Eliminar(idcliente) {
        if (confirm("¿Esta seguro que quieres eliminar el registro " + idcliente + " ?")) {

            var dato = {};
            dato.id = idcliente
            var datojson = JSON.stringify(dato);
            $.ajax({
                type: "DELETE",
                url: 'http://localhost/apieventos/delete.php',
                data: datojson,
                dataType: "json",
                success: function(response) {
                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Your file has been deleted.",
                                icon: "success"
                                
                            });

                        }
                    });
                }
            });
        }
    }
    
</script>
<script>
    function Editar(idcliente) {
        if (confirm("¿Esta seguro que quieres eliminar el registro " + idcliente + " ?")) {

            var dato = {};
            dato.id = idcliente
            var datojson = JSON.stringify(dato);
            $.ajax({
                type: "UPDATE",
                url: 'http://localhost/apieventos/.php',
                data: datojson,
                dataType: "json",
                success: function(response) {
                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Your file has been deleted.",
                                icon: "success"
                                
                            });

                        }
                    });
                }
            });
        }
    }
</script>
<script>
    $(document).ready(function() {
        $('#tblcliente').DataTable();
    });
</script>
<?php
include ('add.php');
?>