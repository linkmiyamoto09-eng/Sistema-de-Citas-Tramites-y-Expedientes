@extends('errors.layout')
@section('code', '403')
@section('title', 'Acceso Denegado')
@section('message', $exception->getMessage() ?: 'No cuentas con los permisos necesarios para consultar o modificar este recurso.')

