@extends('errors.aviso')

@section('titulo', 'Demasiados intentos')
@section('mensaje', 'Demasiados intentos seguidos')
@section('detalle', 'Por seguridad hay que esperar un minuto antes de volver a intentarlo. Después, vuelve atrás y envía el formulario una sola vez.')

@section('acciones')
  <a class="btn primary" href="{{ url()->previous() }}">Volver</a>
@endsection
