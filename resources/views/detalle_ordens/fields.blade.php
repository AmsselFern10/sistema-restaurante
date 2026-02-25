<!-- Orden Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('orden_id', 'Orden Id:') !!}
    {!! Form::number('orden_id', null, ['class' => 'form-control', 'required']) !!}
</div>

<!-- Menu Id Field -->
<div class="form-group col-sm-6">
    {!! Form::label('menu_id', 'Menu Id:') !!}
    {!! Form::number('menu_id', null, ['class' => 'form-control', 'required']) !!}
</div>

<!-- Cantidad Field -->
<div class="form-group col-sm-6">
    {!! Form::label('cantidad', 'Cantidad:') !!}
    {!! Form::number('cantidad', null, ['class' => 'form-control', 'required']) !!}
</div>

<!-- Precio Unitario Field -->
<div class="form-group col-sm-6">
    {!! Form::label('precio_unitario', 'Precio Unitario:') !!}
    {!! Form::number('precio_unitario', null, ['class' => 'form-control', 'required']) !!}
</div>

<!-- Subtotal Field -->
<div class="form-group col-sm-6">
    {!! Form::label('subtotal', 'Subtotal:') !!}
    {!! Form::number('subtotal', null, ['class' => 'form-control', 'required']) !!}
</div>

<!-- Notas Especificas Field -->
<div class="form-group col-sm-12 col-lg-12">
    {!! Form::label('notas_especificas', 'Notas Especificas:') !!}
    {!! Form::textarea('notas_especificas', null, ['class' => 'form-control', 'maxlength' => 65535, 'maxlength' => 65535]) !!}
</div>