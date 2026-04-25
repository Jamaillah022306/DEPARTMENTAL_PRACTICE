@extends('layouts.app')
@section('title', 'Add Rice Item')
@section('content')
{{-- Modal is handled in index.blade.php, redirect back --}}
<script>window.location = "{{ route('rice.index') }}";</script>
@endsection