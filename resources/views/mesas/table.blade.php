<div class="card-body p-0">
    <div class="table-responsive">
        <table class="table" id="mesas-table">
            <thead>
            <tr>
                <th>Nombre</th>
                <th>Capacidad</th>
                <th>Area</th>
                <th>Estado</th>
                <th>Notas</th>
                <th colspan="3">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($mesas as $mesa)
                <tr>
                    <td>{{ $mesa->nombre }}</td>
                    <td>{{ $mesa->capacidad }}</td>
                    <td>{{ $mesa->area }}</td>
                    <td>{{ $mesa->estado }}</td>
                    <td>{{ $mesa->notas }}</td>
                    <td  style="width: 120px">
                        {!! Form::open(['route' => ['mesas.destroy', $mesa->id], 'method' => 'delete']) !!}
                        <div class='btn-group'>
                            <a href="{{ route('mesas.show', [$mesa->id]) }}"
                               class='btn btn-default btn-xs'>
                                <i class="far fa-eye"></i>
                            </a>
                            <a href="{{ route('mesas.edit', [$mesa->id]) }}"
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
            @include('adminlte-templates::common.paginate', ['records' => $mesas])
        </div>
    </div>
</div>
