<!-- Codigo Field -->
<div class="col-sm-12">
    {!! Form::label('codigo', 'Codigo:') !!}
    <p>{{ $orden->codigo }}</p>
</div>

<!-- Mesa Id Field -->
<div class="col-sm-12">
    {!! Form::label('mesa_id', 'Mesa Id:') !!}
    <p>{{ $orden->mesa_id }}</p>
</div>

<!-- User Id Field -->
<div class="col-sm-12">
    {!! Form::label('user_id', 'User Id:') !!}
    <p>{{ $orden->user_id }}</p>
</div>

<!-- Subtotal Field -->
<div class="col-sm-12">
    {!! Form::label('subtotal', 'Subtotal:') !!}
    <p>{{ $orden->subtotal }}</p>
</div>

<!-- Descuento Field -->
<div class="col-sm-12">
    {!! Form::label('descuento', 'Descuento:') !!}
    <p>{{ $orden->descuento }}</p>
</div>

<!-- Propina Field -->
<div class="col-sm-12">
    {!! Form::label('propina', 'Propina:') !!}
    <p>{{ $orden->propina }}</p>
</div>

<!-- Total Field -->
<div class="col-sm-12">
    {!! Form::label('total', 'Total:') !!}
    <p>{{ $orden->total }}</p>
</div>

<!-- Cliente Nombre Field -->
<div class="col-sm-12">
    {!! Form::label('cliente_nombre', 'Cliente Nombre:') !!}
    <p>{{ $orden->cliente_nombre }}</p>
</div>

<!-- Cliente Telefono Field -->
<div class="col-sm-12">
    {!! Form::label('cliente_telefono', 'Cliente Telefono:') !!}
    <p>{{ $orden->cliente_telefono }}</p>
</div>

<!-- Metodo Pago Field -->
<div class="col-sm-12">
    {!! Form::label('metodo_pago', 'Metodo Pago:') !!}
    <p>{{ $orden->metodo_pago }}</p>
</div>

<!-- Estado Pago Field -->
<div class="col-sm-12">
    {!! Form::label('estado_pago', 'Estado Pago:') !!}
    <p>{{ $orden->estado_pago }}</p>
</div>

<!-- Notas Field -->
<div class="col-sm-12">
    {!! Form::label('notas', 'Notas:') !!}
    <p>{{ $orden->notas }}</p>
</div>

