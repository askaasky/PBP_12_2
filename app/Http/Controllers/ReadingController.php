<?php
namespace App\Http\Controllers;
use App\Models\Reading;
use Illuminate\Http\Request;
class ReadingController extends Controller
{
    public function index()
    {
        $readings = Reading::all();

        return view('index', compact('readings'));
    }
    public function create()
    {
        return view('create');
    }
    public function store(Request $request)
    {
        Reading::create([
            'title' => $request->title,
            'type' => $request->type,
            'status' => $request->status,
        ]);

        return redirect('/');
    }
    // DELETE 
    public function destroy($id)
    {
        Reading::destroy($id);

        return redirect('/');
    }
}