<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;
use Exception;
use Illuminate\Support\Facades\Log;

class TattoController extends Controller
{
    public function index()
{
    try {
        $feedbacks = Feedback::all();
        return view('home', compact('feedbacks'));
    } catch (Exception $e) {
        Log::error('Erro ao buscar feedbacks: ' . $e->getMessage());
        return view('home')->with('error', 'Não foi possível carregar os feedbacks.');
    }
}


    
}
