<div class="card-body p-0">
    <div class="table-responsive">
        <table class="table" id="modificadors-table">
            <thead>
            <tr>
                <th>Menu Id</th>
                <th>Nombre</th>
                <th>Precio Adicional</th>
                <th>Activo</th>
                <th colspan="3">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($modificadors as $modificador)
                <tr>
                    <td>{{ $modificador->menu_id }}</td>
                    <td>{{ $modificador->nombre }}</td>
                    <td>{{ $modificador->precio_adicional }}</td>
                    <td>{{ $modificador->activo }}</td>
                    <td  style="width: 120px">
                        {!! Form::open(['route' => ['modificadors.destroy', $modificador->id], 'method' => 'delete']) !!}
                        <div class='btn-group'>
                            <a href="{{ route('modificadors.show', [$modificador->id]) }}"
                               class='btn btn-default btn-xs'>
                                <i class="far fa-eye"></i>
                            </a>
                            <a href="{{ route('modificadors.edit', [$modificador->id]) }}"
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
            @include('adminlte-templates::common.paginate', ['records' => $modificadors])
        </div>
    </div>
</div>
