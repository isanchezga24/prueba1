<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Autoa;
use App\Models\User;

class AutoaController extends Controller
{
    public function index() {
        $autos = Autoa::with('user')->get();
        return view('index', compact('autos'));
    }

    public function create() {
        $users = User::all();
        return view('create', compact('users'));
    }

    public function store(Request $request) {
        $request->validate([
            'plaka' => 'required',
            'marka' => 'required', 
            'modeloa' => 'required'
        ]);

        $userId = $request->input('existing_user_id');

        if (!$userId) {
            $request->validate([
                'new_izena' => 'required',
                'new_abizena' => 'required',
                'new_posta' => 'required|email|unique:users,posta_elektronikoa'
            ]);

            $user = User::create([
                'izena' => $request->new_izena,
                'abizena' => $request->new_abizena,
                'posta_elektronikoa' => $request->new_posta,
                'password' => bcrypt('password') 
            ]);
            $userId = $user->id;
        }

        Autoa::create([
            'plaka' => $request->plaka,
            'marka' => $request->marka,
            'modeloa' => $request->modeloa,
            'user_id' => $userId
        ]);

        return redirect()->route('autoa.index');
    }

    public function destroy($id) {
        $auto = Autoa::findOrFail($id);
        $auto->delete();
        return back();
    }
 
    public function search(Request $request) {
        $query = $request->input('q');
        $autos = Autoa::with('user')->where('plaka', 'LIKE', "%{$query}%")->get();
        return view('search', compact('autos'));
    }

    public function advancedSearch(Request $request) {
        $users = User::all();
        $autos = [];

        if ($request->has('search_type')) {
            if ($request->search_type == 'date' && $request->date) {
                $autos = Autoa::whereDate('created_at', $request->date)->with('user')->get();
            } elseif ($request->search_type == 'user' && $request->user_id) {
                $autos = Autoa::where('user_id', $request->user_id)->with('user')->get();
            }
        }

        return view('advanced_search', compact('users', 'autos'));
    }
}