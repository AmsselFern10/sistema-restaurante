<!-- Nombre Field -->
<div class="col-sm-12">
    {!! Form::label('nombre', 'Nombre:') !!}
    <p>{{ $mesa->nombre }}</p>
</div>

<!-- Capacidad Field -->
<div class="col-sm-12">
    {!! Form::label('capacidad', 'Capacidad:') !!}
    <p>{{ $mesa->capacidad }}</p>
</div>

<!-- Area Field -->
<div class="col-sm-12">
    {!! Form::label('area', 'Area:') !!}
    <p>{{ $mesa->area }}</p>
</div>

<!-- Estado Field -->
<div class="col-sm-12">
    {!! Form::label('estado', 'Estado:') !!}
    <p>{{ $mesa->estado }}</p>
</div>

<!-- Notas Field -->
<div class="col-sm-12">
    {!! Form::label('notas', 'Notas:') !!}
    <p>{{ $mesa->notas }}</p>
</div>

