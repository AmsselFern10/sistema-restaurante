<div class="card-body p-0">
    <div class="table-responsive">
        <table class="table" id="menus-table">
            <thead>
            <tr>
                <th>Nombre Producto</th>
                <th>Precio</th>
                <th>Categoria</th>
                <th>Descripcion</th>
                <th>Notas</th>
                <th>Imagen Url</th>
                <th>Activo</th>
                <th colspan="3">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($menus as $menu)
                <tr>
                    <td>{{ $menu->nombre_producto }}</td>
                    <td>{{ $menu->precio }}</td>
                    <td>{{ $menu->categoria }}</td>
                    <td>{{ $menu->descripcion }}</td>
                    <td>{{ $menu->notas }}</td>
                    <td>{{ $menu->imagen_url }}</td>
                    <td>{{ $menu->activo }}</td>
                    <td  style="width: 120px">
                        {!! Form::open(['route' => ['menus.destroy', $menu->id], 'method' => 'delete']) !!}
                        <div class='btn-group'>
                            <a href="{{ route('menus.show', [$menu->id]) }}"
                               class='btn btn-default btn-xs'>
                                <i class="far fa-eye"></i>
                            </a>
                            <a href="{{ route('menus.edit', [$menu->id]) }}"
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
            @include('adminlte-templates::common.paginate', ['records' => $menus])
        </div>
    </div>
</div>
