@extends('layouts.app')
@section('title', 'New Order')
@section('content')
{{-- Modal is handled in index.blade.php, redirect back --}}
<script>window.location = "{{ route('orders.index') }}";</script>
@endsection