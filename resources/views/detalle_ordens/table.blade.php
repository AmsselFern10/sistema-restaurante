<div class="card-body p-0">
    <div class="table-responsive">
        <table class="table" id="detalle-ordens-table">
            <thead>
            <tr>
                <th>Orden Id</th>
                <th>Menu Id</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
                <th>Notas Especificas</th>
                <th colspan="3">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($detalleOrdens as $detalleOrden)
                <tr>
                    <td>{{ $detalleOrden->orden_id }}</td>
                    <td>{{ $detalleOrden->menu_id }}</td>
                    <td>{{ $detalleOrden->cantidad }}</td>
                    <td>{{ $detalleOrden->precio_unitario }}</td>
                    <td>{{ $detalleOrden->subtotal }}</td>
                    <td>{{ $detalleOrden->notas_especificas }}</td>
                    <td  style="width: 120px">
                        {!! Form::open(['route' => ['detalleOrdens.destroy', $detalleOrden->id], 'method' => 'delete']) !!}
                        <div class='btn-group'>
                            <a href="{{ route('detalleOrdens.show', [$detalleOrden->id]) }}"
                               class='btn btn-default btn-xs'>
                                <i class="far fa-eye"></i>
                            </a>
                            <a href="{{ route('detalleOrdens.edit', [$detalleOrden->id]) }}"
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
            @include('adminlte-templates::common.paginate', ['records' => $detalleOrdens])
        </div>
    </div>
</div>
