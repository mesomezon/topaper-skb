@extends('layouts.app')

@section('title', __('sheets.'.$definition['key'].'.title'))

@section('content')
    <livewire:sheet-list :kind="$definition['livewire']" />
@endsection
