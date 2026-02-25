<div class="card-body p-0">
    <div class="table-responsive">
        <table class="table" id="ordens-table">
            <thead>
            <tr>
                <th>Codigo</th>
                <th>Mesa Id</th>
                <th>User Id</th>
                <th>Subtotal</th>
                <th>Descuento</th>
                <th>Propina</th>
                <th>Total</th>
                <th>Cliente Nombre</th>
                <th>Cliente Telefono</th>
                <th>Metodo Pago</th>
                <th>Estado Pago</th>
                <th>Notas</th>
                <th colspan="3">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($ordens as $orden)
                <tr>
                    <td>{{ $orden->codigo }}</td>
                    <td>{{ $orden->mesa_id }}</td>
                    <td>{{ $orden->user_id }}</td>
                    <td>{{ $orden->subtotal }}</td>
                    <td>{{ $orden->descuento }}</td>
                    <td>{{ $orden->propina }}</td>
                    <td>{{ $orden->total }}</td>
                    <td>{{ $orden->cliente_nombre }}</td>
                    <td>{{ $orden->cliente_telefono }}</td>
                    <td>{{ $orden->metodo_pago }}</td>
                    <td>{{ $orden->estado_pago }}</td>
                    <td>{{ $orden->notas }}</td>
                    <td  style="width: 120px">
                        {!! Form::open(['route' => ['ordens.destroy', $orden->id], 'method' => 'delete']) !!}
                        <div class='btn-group'>
                            <a href="{{ route('ordens.show', [$orden->id]) }}"
                               class='btn btn-default btn-xs'>
                                <i class="far fa-eye"></i>
                            </a>
                            <a href="{{ route('ordens.edit', [$orden->id]) }}"
                               class='btn btn-default btn-xs'>
                                <i class="far fa-edit"></i>
                            </a>
                            {!! Form::button('<i class="far fa-trash-alt"></i>', ['type' => 'submit', 'class' => 'btn btn-danger btn-xs', 'onclick' => "return confirm('Are you sure?')"]) !!}
                        </div>
                        {!! Form::close() !!}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="card-footer clearfix">
        <div class="float-right">
            @include('adminlte-templates::common.paginate', ['records' => $ordens])
        </div>
    </div>
</div>
