@extends('template')
@section('content')
<h1 class="mt-4 mx-auto w-[50%] text-center text-4xl ">Edit Flight</h1>
    <form class="p-4 m-auto w-[50%] border rounded-2xl shadow-2xl flex mt-5 flex-col" action="{{ route('flights_update', $flight['id'] ) }}" method="POST">
        @csrf

        <label class="text-2xl mb-2" for="name">Flight Name :</label>
        <input class="p-2 rounded border" type="text" name="name" value="{{ $flight['name'] }}">
        <button type="submit"
            class="bg-green-500 text-amber-50 text-2xl rounded shadow-2xl w-fit mt-3 mx-auto px-3 cursor-pointer">Save Changes</button>
    </form>
@endsection
@section('title')
<title>Edit Flight</title>
@endsection
