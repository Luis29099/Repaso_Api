<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function index()
    {
        // $category = Category::included()->findOrFail(2);
        // $categories=Category::included()->get();
      //  $categories=Category::included()->filter()->sort()->get();
        // $agenda=Agenda::included()->filter()->sort()->get();
        $businesses=Business::included()->filter()->sort()->getOrPaginate();
        //$categories=Category::included()->filter()->get();

        //$categories = Category::all();
        //$categories = Category::with(['posts.user'])->get();

        return response()->json($businesses);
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

        $business = Business::create($request->all());

        return response()->json($business);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show($id) //si se pasa $id se utiliza la comentada
    {
        $business = Business::findOrFail($id);
        // $category = Category::with(['posts.user'])->findOrFail($id);
        // $category = Category::with(['posts'])->findOrFail($id);
        return response()->json($business);
    }

    public function update(Request $request, Business $business)
    {
        $request->validate([
            'nota' => 'required|max:255',
            'fecha' => 'required|max:255',
            'fecha_fin' => 'required|max:255' . $business->id,

        ]);

        $business->update($request->all());

        return $business;
    }

    public function destroy(Business $business)
    {
        $business->delete();
        return $business;
    }
}
