@extends('template')
@section('content')
    <div class="container mx-auto py-4">
        <h1 class="text-5xl text-center p-2 text-shadow-red-700 text-bold">Flights</h1>
        <a href="{{ route('flights_add') }}"
            class="bg-red-300 rounded cursor-pointer mx-auto block w-fit text-center py-2 hover:bg-red-500 hover:text-black transition-all mt-3 px-2">Add
            Flight</a>
        @if (@isset($flights) && count($flights) > 0)
            <table class=" table mx-auto w-full  md:w-[88%]  py-5 border-slate-400 mt-4  ">
                <thead class="bg-gray-50 text-blue-900 py-3">
                    <tr>
                        <th class="border border-slate-300 px-4 py-2">Flight Name</th>
                        <th class="border border-slate-300 px-4 py-2">Created At</th>
                        <th class="border border-slate-300 px-4 py-2"></th>
                        <th class="border border-slate-300 px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-blue-600 py-5">
                    @foreach ($flights as $flight)
                        <tr class="bg-gray-100 hover:bg-gray-200 cursor-pointer">
                            <td class="text-center hover:text-amber-500"> {{ strtoupper($flight['name']) }}</td>
                            <td class="text-center hover:text-amber-500"> {{ $flight['created_at'] }}</td>
                            <td class="flex justify-center align-items-center hover:text-amber-500"> <a
                                    href="{{ route('flights_delete', $flight['id']) }}"
                                    class="bg-red-600 rounded text-white text-bold text-4xl cursor-pointer mx-auto  w-fit flex justify-center align-items-center  hover:bg-red-200 hover:text-black transition-all px-2 py-1">&times;</a>
                            </td>
                            <td class="text-center hover:text-amber-500"> <a
                                    href="{{ route('flights_edit', $flight['id']) }}"
                                    class="bg-green-600 rounded text-white text-bold text-2xl cursor-pointer mx-auto  w-fit flex justify-center align-items-center  hover:bg-green-200 hover:text-black transition-all p-2 ">&#9998;</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
@section('title')
    <title>Flights</title>
@endsection
