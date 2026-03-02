@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/list.css') }}">

@endsection

@section('content')
<table>
        <tr>
            <th>id</th>
            <th>name</th>
            <th>bio</th>
            <th>age</th>
            <th>is_active</th>
        </tr>
            <tr>
                <td>{{ $author->id }}</td>
                <td>{{ $author->name }}</td>
                <td>{{ $author->bio }}</td>
                <td>{{ $author->age }}</td>
                <td>{{ $author->is_active ? 'public' : 'private' }}</td>
            </tr>


    </table>

@endsection
