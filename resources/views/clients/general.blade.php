@extends('layouts.app_dash')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="mb-2">
                <h1>Listado General de Equipos de Clientes</h1>  
            </div>


            <div class="separator mb-5"></div>
            <livewire:clients.equipment-general/> 
        </div>
    </div>
</div>


@endsection
@push('scripts')
    <script src="{{asset('js/clients.js')}}"></script>  
    <!-- Buttons extension CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <!-- Buttons extension -->
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script> 
   <script>               
      
    var ClientsTable= $('#clients_table').DataTable({                
        "language": {
        "decimal": "",
        "emptyTable": "No hay información",
        "info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
        "infoEmpty": "Mostrando 0 to 0 of 0 Entradas",
        "infoFiltered": "(Filtrado de _MAX_ total entradas)",
        "infoPostFix": "",
        "thousands": ",",
        "lengthMenu": "Mostrar _MENU_ Entradas",
        "loadingRecords": "Cargando...",
        "processing": "Procesando...",
        "search": "Buscar:",
        "zeroRecords": "Sin resultados encontrados",
            "paginate": {
                "first": "Primero",
                "last": "Ultimo",
                "next": "Siguiente",
                "previous": "Anterior"
            }
        },
        responsive: true,
        processing: true,
        serverSide: true,
        Search:true,
        ajax: {
            url: '{!! route('Equipments.data') !!}',
        },
        dom: 'Bfrtip', // << NECESARIO para mostrar los botones
        buttons: [
            // {
            //     extend: 'csvHtml5',
            //     text: 'Exportar CSV',
            //     exportOptions: {
            //         columns: ':visible' // o [0,1,2,3,...] si quieres especificar columnas
            //     }
            // },
            {
                extend: 'excelHtml5',
                text: 'Exportar Excel'
            },
            // {
            //     extend: 'pdfHtml5',
            //     text: 'Exportar PDF'
            // },
            {
                extend: 'print',
                text: 'Imprimir'
            }
        ],
        columns: [
            { data: 'cliente_equipo', name: 'clients.name', orderable:false},
            { data: 'marca_name', name: 'marcas.nombre', orderable:false},
            { data: 'modelo_name', name: 'modelos.nombre', orderable:false},
            { data: 'nombre_modelo_name', name: 'nombre_modelos.nombre', orderable:false},
            { data: 'serial', name: 'serial', orderable:false},
            { data: 'numero_interno', name: 'numero_interno', orderable:false},
            { data: 'ubicacion', name: 'ubicacion', orderable:false},
            // { data: 'typeNumID', name: 'numID'},
            // { data: 'direccion', name: 'direccion' , orderable:false, searchable:false},
            // { data: 'telefono', name: 'telefono' , orderable:false, searchable:false},
            // {data: 'marginPorc', name:'marginPorc'},
            // { data: 'date_created', name: 'date_created', orderable:false, searchable:false },
            // { data: 'actions', name: 'actions', orderable:false, searchable:false },
        ],
        initComplete: function () {
            this.api()
            .columns()
            .every(function () {
                var number_col = this[0][0]

                // if(number_col == 0 || number_col == 2){
                
                    let column = this;
                    let title = column.header().textContent;

                    // Create input element
                    let input = document.createElement('input');
                    input.placeholder = title;
                    input.classList.add("form-control");
                    column.header().replaceChildren(input);

                    // Event listener for user input
                    input.addEventListener('keyup', () => {
                        if (column.search() !== this.value) {
                            column.search(input.value).draw();
                        }
                    });
                // }
                
            });
        }
    });
    $('#search-form').on('submit', function(e) {
        ClientsTable.draw();
        e.preventDefault();
    });
    //metodo para eliminar registro
    function drop(event){
        var ID =event.id;
        let confirmacion=confirm("¿Esta seguro de eliminar? No puede reversar esta accion.");
        if(confirmacion){
            $.ajax({
                url: $("#form_clients #_url").val() +"/"+ ID,
                headers: {'X-CSRF-TOKEN': $('#_token').val()},
                type: 'DELETE',
                success: function (response) {
                  var json = $.parseJSON(response);
                  if(json.success){
                    $('#clients_table').DataTable().ajax.reload();
                    alert('Cliente eliminado exitosamente');
                    location.href=$("#_url").val();
                    }else{
                    alert(json.data);
                    }
                }
              }).fail( function( response ) {
                alert( 'Error 101-1 : No se puede Eliminar - Este registro hace parte de otro modulo!' );
            });
            return false;
                
        }
    }
    function vaciarEditInputs(){
            $("#_edit_id").val("");
            $('#edit_name_reference').val("");
            $('#edit_weights_pounds').val("");
            $('#edit_description').val("");
            $('#edit_brand').val("");
            $('#edit_notes').val("");
        }

    function edit(event){
        vaciarEditInputs();
        var ID =event.id;
            $.ajax({
                url: $("#form_clients #_url").val() +"/"+ID+"/edit" ,
                headers: {'X-CSRF-TOKEN': $('#_token').val()},
                type: 'GET',
                success: function (response) {
                  var json = $.parseJSON(response);
                  if(json.success){
                    $('#EditClients').modal('show');
                    $("#_edit_id").val(json.data.id);
                    $('#edit_fullnameClient').val(json.data.name);
                    $('#edit_typeId').val(json.data.typeID);
                    $('#edit_identificationClient').val(json.data.numID);
                    $('#edit_directionClient').val(json.data.direccion);
                    $('#edit_phoneClient').val(json.data.telefono);
                    $('#edit_marginClient').val(json.data.margen);
                    }else{
                    alert(json.data);
                    }
                }
              }).fail( function( response ) {
                alert( 'Error 101-1 : Ha ocurrido un error!' );
            });
            return false;
    }

   
    </script>
@endpush