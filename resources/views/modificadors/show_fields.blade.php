<!-- Menu Id Field -->
<div class="col-sm-12">
    {!! Form::label('menu_id', 'Menu Id:') !!}
    <p>{{ $modificador->menu_id }}</p>
</div>

<!-- Nombre Field -->
<div class="col-sm-12">
    {!! Form::label('nombre', 'Nombre:') !!}
    <p>{{ $modificador->nombre }}</p>
</div>

<!-- Precio Adicional Field -->
<div class="col-sm-12">
    {!! Form::label('precio_adicional', 'Precio Adicional:') !!}
    <p>{{ $modificador->precio_adicional }}</p>
</div>

<!-- Activo Field -->
<div class="col-sm-12">
    {!! Form::label('activo', 'Activo:') !!}
    <p>{{ $modificador->activo }}</p>
</div>

