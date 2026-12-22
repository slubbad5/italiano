<?php

namespace App\Http\Controllers;

class MealController extends Controller
{
   
    private function meals()
    {
        return [
            ['id' => 1, 'name' => 'بيتزا مارغريتا', 'price' => 45, 'category' => 'أطباق رئيسية'],
            ['id' => 2, 'name' => 'باستا ألفريدو',  'price' => 55, 'category' => 'أطباق رئيسية'],
            ['id' => 3, 'name' => 'لازانيا لحم',    'price' => 60, 'category' => 'أطباق رئيسية'],
            ['id' => 4, 'name' => 'بروشيتا',        'price' => 20, 'category' => 'مقبلات'],
            ['id' => 5, 'name' => 'سلطة سيزر',      'price' => 28, 'category' => 'مقبلات'],
            ['id' => 6, 'name' => 'تيراميسو',       'price' => 30, 'category' => 'حلويات'],
        ];
    }

  
    public function index()
    {
        $meals = $this->meals();

        return view('meals.index', ['meals' => $meals]);
    }

    
    public function show($id)
    {
        $meals = $this->meals();
        $meal = null;

     
        foreach ($meals as $item) {
            if ($item['id'] == $id) {
                $meal = $item;
            }
        }

   
        if ($meal == null) {
            abort(404);
        }

        return view('meals.show', ['meal' => $meal]);
    }
}