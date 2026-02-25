<!-- Codigo Field -->
<div class="form-group col-sm-6">
    {!! Form::label('codigo', 'Codigo:') !!}
    {!! Form::text('codigo', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}
</div>

<!-- Mesa Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('mesa_id', 'Mesa Id:') !!}
    {!! Form::number('mesa_id', null, ['class' => 'form-control']) !!}
</div>

<!-- User Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('user_id', 'User Id:') !!}
    {!! Form::number('user_id', null, ['class' => 'form-control', 'required']) !!}
</div>

<!-- Subtotal Field -->
<div class="form-group col-sm-6">
    {!! Form::label('subtotal', 'Subtotal:') !!}
    {!! Form::number('subtotal', null, ['class' => 'form-control', 'required']) !!}
</div>

<!-- Descuento Field -->
<div class="form-group col-sm-6">
    {!! Form::label('descuento', 'Descuento:') !!}
    {!! Form::number('descuento', null, ['class' => 'form-control', 'required']) !!}
</div>

<!-- Propina Field -->
<div class="form-group col-sm-6">
    {!! Form::label('propina', 'Propina:') !!}
    {!! Form::number('propina', null, ['class' => 'form-control', 'required']) !!}
</div>

<!-- Total Field -->
<div class="form-group col-sm-6">
    {!! Form::label('total', 'Total:') !!}
    {!! Form::number('total', null, ['class' => 'form-control', 'required']) !!}
</div>

<!-- Cliente Nombre Field -->
<div class="form-group col-sm-6">
    {!! Form::label('cliente_nombre', 'Cliente Nombre:') !!}
    {!! Form::text('cliente_nombre', null, ['class' => 'form-control', 'maxlength' => 255, 'maxlength' => 255]) !!}
</div>

<!-- Cliente Telefono Field -->
<div class="form-group col-sm-6">
    {!! Form::label('cliente_telefono', 'Cliente Telefono:') !!}
    {!! Form::text('cliente_telefono', null, ['class' => 'form-control', 'maxlength' => 255, 'maxlength' => 255]) !!}
</div>

<!-- Metodo Pago Field -->
<div class="form-group col-sm-6">
    {!! Form::label('metodo_pago', 'Metodo Pago:') !!}
    {!! Form::text('metodo_pago', null, ['class' => 'form-control', 'maxlength' => 20, 'maxlength' => 20]) !!}
</div>

<!-- Estado Pago Field -->
<div class="form-group col-sm-6">
    {!! Form::label('estado_pago', 'Estado Pago:') !!}
    {!! Form::text('estado_pago', null, ['class' => 'form-control', 'required', 'maxlength' => 20, 'maxlength' => 20]) !!}
</div>

<!-- Notas Field -->
<div class="form-group col-sm-12 col-lg-12">
    {!! Form::label('notas', 'Notas:') !!}
    {!! Form::textarea('notas', null, ['class' => 'form-control', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>