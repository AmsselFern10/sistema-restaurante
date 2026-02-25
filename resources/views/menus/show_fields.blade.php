<!-- Nombre Producto Field -->
<div class="col-sm-12">
    {!! Form::label('nombre_producto', 'Nombre Producto:') !!}
    <p>{{ $menu->nombre_producto }}</p>
</div>

<!-- Precio Field -->
<div class="col-sm-12">
    {!! Form::label('precio', 'Precio:') !!}
    <p>{{ $menu->precio }}</p>
</div>

<!-- Categoria Field -->
<div class="col-sm-12">
    {!! Form::label('categoria', 'Categoria:') !!}
    <p>{{ $menu->categoria }}</p>
</div>

<!-- Descripcion Field -->
<div class="col-sm-12">
    {!! Form::label('descripcion', 'Descripcion:') !!}
    <p>{{ $menu->descripcion }}</p>
</div>

<!-- Notas Field -->
<div class="col-sm-12">
    {!! Form::label('notas', 'Notas:') !!}
    <p>{{ $menu->notas }}</p>
</div>

<!-- Imagen Url Field -->
<div class="col-sm-12">
    {!! Form::label('imagen_url', 'Imagen Url:') !!}
    <p>{{ $menu->imagen_url }}</p>
</div>

<!-- Activo Field -->
<div class="col-sm-12">
    {!! Form::label('activo', 'Activo:') !!}
    <p>{{ $menu->activo }}</p>
</div>

