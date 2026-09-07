<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth; // Import the Auth facade
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Schema;


use Illuminate\Validation\ValidationException;

use App\Models\Demandes_conge;
use App\Models\User;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     */
    public function __construct()
    {
        //$this->middleware('auth'); or i can use the Route::middleware
    }

    /**
     * Show the application dashboard.
     *
     */
    public function index()
    {
        $userInfo = auth()->user();
        $departments = $userInfo->getAccessibleServices();
        $filesQuery = \App\Models\UploadedFile::whereIn('department', $departments)
            ->when(!$userInfo->canSeeAllFiles(), fn ($query) => $query->where('user_id', $userInfo->id));
        $dashboardStats = [
            'documents' => (clone $filesQuery)->count(),
            'departments' => $departments->count(),
            'pending' => $userInfo->demandes()->whereNotIn('status', ['Validé', 'Refusé'])->count(),
        ];
        $recentFiles = $filesQuery->latest()->limit(5)->get();
        $userResp = $userInfo->select('nom', 'prénom')
        ->where('matricule', '=', $userInfo->responsable_hiarchique ? $userInfo->responsable_hiarchique : $userInfo->directeur ) 
        ->first();

        // `dcinfo` belongs to the legacy database and is not present in a fresh
        // installation. Keep the profile usable when no leave-request source exists.
        $dcinfo = Schema::hasTable('dcinfo')
            ? DB::select('select v_resp, v_dir, v_rh, status, raison_refus, id, nom_pdf from dcinfo where user_id = ? order by id desc', [$userInfo->id])
            : [];
        $nomPDF = !empty($dcinfo) ? ($dcinfo[0]->nom_pdf ?? 'NOT_FOUND') : 'Vous n\'avez pas encore de demandes';
        $dcinfoRecord = $dcinfo[0] ?? (object)[
            'v_resp' => null,
            'v_dir' => null,
            'v_rh' => null,
            'status' => null,
            'id' => null,
            'nom_pdf' => null,
            'raison_refus' => null
        ];

        return view('home',[    'userInfo'=> $userInfo,
                                'dashboardStats' => $dashboardStats,
                                'recentFiles' => $recentFiles,
                                'userResp'=> $userResp,
                                'file'=> $nomPDF,
                                'dcinfo' => $dcinfoRecord,
                            ]);
    }

    public function updateEmail()
    {
        // dd($user_id, $request->email);
        try {        
            $userForm = request();
            
            $userForm->validate([
                'email' => ['required', 'email', \Illuminate\Validation\Rule::unique('users')->ignore(Auth::id())],
            ], [
                'error' => 'Veuillez entrer une adresse email valide et non utilisé.',
            ]);
            
            $user = Auth::user();
            
            $user->update([
                'email'=> $userForm->email,
            ]);
            // session()->flash('success','Email enregistré avec succès.');
            return redirect()->route('home')->with('succes', 'Email enregistré avec succès.');
        }catch (Exception $e) {
            // session()->put('error', $e->getMessage() . 'Verifier votre email que vous avais saisis.');
            return redirect()->route('home')->with('error', 'Veuillez entrer une adresse email valide et non déjà utilisé.');
        }
    }
    public function updatePicture(Request $request)
    {
        try {
            $request->validate([
                'profile_picture' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $user = Auth::user();
            if ($request->file('profile_picture')) {
                if ($user->profile_picture) {
                    $user->deleteProfilePicture();
                }
                $file = $request->file('profile_picture');
                $filename = $user->matricule . '_' . $user->nom . '_img.' . $file->getClientOriginalExtension();

                // Store the file in the specified directory
                $file->storeAs('profiles_imgs', $filename);

                // Update the user's profile_picture field with the path
                $user->profile_picture = $filename;
                $user->save();
            }
            return redirect()->back()->with('succes', 'Photo de profil modifiée avec succès.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Image incompatible (max taille 2Mo, format: jpeg, png, jpg)');
        }
    }
    public function deleteProfilePicture()
    {
        $user = Auth::user();
        if ($user->deleteProfilePicture()) {
            return redirect()->back()->with('succes', 'Photo profile supprimée avec succès.');
        } else {
            return redirect()->back()->with('error', 'Impossible de supprimer la photo de profil.');
        }
    }
    public function getProfileImage($filename)
    {
        abort_unless($filename === basename($filename), 404);
        $path = storage_path('app/profiles_imgs/' . $filename);

        if (!File::exists($path)) {
            abort(404);
        }

        $file = File::get($path);
        $type = File::mimeType($path);

        $response = Response::make($file, 200);
        $response->header("Content-Type", $type);

        return $response;
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'same:confirm_new_password'],
        ]);
        $request->user()->update(['password' => $request->new_password]);
        return back()->with('success', 'Mot de passe modifié avec succès.');
    }

}
