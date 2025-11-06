<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Apointment;
use Illuminate\Http\Request;

class ApointmentController extends Controller
{
    public function index()
    {
        // $category = Category::included()->findOrFail(2);
        // $categories=Category::included()->get();
      //  $categories=Category::included()->filter()->sort()->get();
        // $agenda=Agenda::included()->filter()->sort()->get();
        $apointments=Apointment::included()->filter()->sort()->getOrPaginate();
        //$categories=Category::included()->filter()->get();

        //$categories = Category::all();
        //$categories = Category::with(['posts.user'])->get();

        return response()->json($apointments);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'nota' => 'required|max:255',
            'fecha' => 'required|max:255',
            'fecha_fin' => 'required|max:255'
        ]);

        $apointment = Apointment::create($request->all());

        return response()->json($apointment);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show($id) //si se pasa $id se utiliza la comentada
    {
        $apointment = Apointment::findOrFail($id);
        // $category = Category::with(['posts.user'])->findOrFail($id);
        // $category = Category::with(['posts'])->findOrFail($id);
        return response()->json($apointment);
    }

    public function update(Request $request, Apointment $apointment)
    {
        $request->validate([
            'nota' => 'required|max:255',
            'fecha' => 'required|max:255',
            'fecha_fin' => 'required|max:255' . $apointment->id,

        ]);

        $apointment->update($request->all());

        return $apointment;
    }

    public function destroy(Apointment $apointment)
    {
        $apointment->delete();
        return $apointment;
    }

}
