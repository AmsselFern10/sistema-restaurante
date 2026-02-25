<!-- Orden Id Field -->
<div class="col-sm-12">
    {!! Form::label('orden_id', 'Orden Id:') !!}
    <p>{{ $detalleOrden->orden_id }}</p>
</div>

<!-- Menu Id Field -->
<div class="col-sm-12">
    {!! Form::label('menu_id', 'Menu Id:') !!}
    <p>{{ $detalleOrden->menu_id }}</p>
</div>

<!-- Cantidad Field -->
<div class="col-sm-12">
    {!! Form::label('cantidad', 'Cantidad:') !!}
    <p>{{ $detalleOrden->cantidad }}</p>
</div>

<!-- Precio Unitario Field -->
<div class="col-sm-12">
    {!! Form::label('precio_unitario', 'Precio Unitario:') !!}
    <p>{{ $detalleOrden->precio_unitario }}</p>
</div>

<!-- Subtotal Field -->
<div class="col-sm-12">
    {!! Form::label('subtotal', 'Subtotal:') !!}
    <p>{{ $detalleOrden->subtotal }}</p>
</div>

<!-- Notas Especificas Field -->
<div class="col-sm-12">
    {!! Form::label('notas_especificas', 'Notas Especificas:') !!}
    <p>{{ $detalleOrden->notas_especificas }}</p>
</div>

