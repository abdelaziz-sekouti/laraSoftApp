<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use Carbon\Carbon;
use Illuminate\Http\Request;
use SebastianBergmann\CodeCoverage\Filter;

use function Symfony\Component\Clock\now;

class FlightsController extends Controller
{
    // index function
    public function index()
    {
        $flights = new Flight();
        $data = $flights->all();
        return view('flights', ['flights' => $data]);
    }

    // add function
    public function add()
    {
        return view('add_flight');
    }

    //  store function
    public function store(Request $request)
    {
        $flights = new Flight();
        $flights['name'] = $request['name'];
        $flights->save();
        $data = $flights->all();
        // dd($data);
        return view('flights',['flights'=>$data]);
    }

    public function edit($id)
    {
        $flight = new Flight();
        $data = $flight->find($id);
        return view('edit_flight',['flight'=>$data]);
    }

     public function update($id,Request $request)
    {
        $flight=new Flight();
        $data = $flight->find($id);

        $data['name'] = $request->name;
        $data->save();
        
        return redirect('flights');
    }

    public function delete($id)
    {
        $flight = new Flight();
        $data=$flight->find($id);
        $data->delete();
        return redirect('flights');

}
}