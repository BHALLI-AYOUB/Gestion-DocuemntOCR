<?php

namespace App\Http\Controllers;
use App\Models\User;

use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\File;
use App\Models\UploadedFile;
use App\Http\Controllers\FileController;
class AnnuaireController extends Controller
{    
    public function index(){
        
        $departments = DB::table('services')
                    ->where('nomService', '!=', '')
                    ->whereNotNull('nomService')
        			->orderBy('nomService', 'asc')
                    ->pluck('nomService');

        return view("annuaire.index",[
            "departments"=> $departments,
        ]);
    }

 public function showDepartment($depart)
{
    $user = auth()->user();
    $depart = str_replace('-', '_', $depart);
    
    if (!$user->getAccessibleServices()->contains($depart)) {
        abort(403, 'Accès refusé à ce département.');
    }

    $users = User::where('service', $depart)
        ->select('id', 'nom', 'prénom', 'matricule', 'fonction', 'service AS depart', 'profile_picture')
        ->get();

    $responsables = User::where('type', 'responsable')
        ->select('matricule', 'nom', 'prénom')
        ->orderBy('nom')
        ->get();
    $directeurs = User::where('type', 'directeur')
        ->select('matricule', 'nom', 'prénom')
        ->orderBy('nom')
        ->get();

    return view("annuaire.showDepartment", [
        'employees' => $users,
        'depart' => $depart,
        'responsables' => $responsables,
        'directeurs' => $directeurs,
    ]);
}

    public function showEmployee($depart, $employee_nom, $employee_id)
    {
        //employe infos
        $employee = User::findOrFail($employee_id);
    
        //leur responsable
        $responsable = User::where('matricule', $employee->responsable_hiarchique)->first(['nom', 'prénom']);
        //leur dir
        $directeur = User::where('matricule', $employee->directeur)->first(['nom', 'prénom']);
        //les service a choisir
        $services = DB::table('services')->pluck('nomService');
        //les resp & dir a choisi
        $responsables = User::where('type', 'responsable')
            ->select('matricule', 'nom', 'prénom')
            ->orderBy('nom')
            ->get();
        $directeurs = User::where('type', 'directeur')
            ->select('matricule', 'nom', 'prénom')
            ->orderBy('nom')
            ->get();
        $employee->resp_matricule = $employee->responsable_hiarchique;
        $employee->dir_matricule = $employee->directeur;
        $employee->responsable_hiarchique = $responsable ? ($responsable->nom . ' ' . $responsable->prénom) : null;
        $employee->directeur = $directeur ? ($directeur->nom . ' ' . $directeur->prénom) : null;    
       if ($employee->service !== $depart) {
            abort(404, 'Employee not found in this department');
        }
        return view('annuaire.showEmployee', compact('employee', 'services', 'responsables', 'directeurs'));
    }
    // public function editEmp($depart, $employee_nom, $employee_id){
    //     $employee = User::findOrFail($employee_id);
    //     return view('annuaire.editEmployee', compact('employee'));
    // }
    public function updateEmp($employee_id, Request $request){
        try {
            $rules = [
                'nom' => 'required|string|max:100',
                'prénom' => 'required|string|max:100',
                'email' => 'nullable|email|max:255',
                'matricule' => 'required|integer',
                'fonction' => 'required|string|max:255',
                'service' => 'required|string|max:255',
                'type' => 'required|string|max:255',
                'solde_conge' => 'required|numeric',
                'responsable_hiarchique' => 'nullable|string|max:255',
                'directeur' => 'nullable|string|max:255',
            ];

            // Validate the request data
            $validatedData = $request->validate($rules);
            // dd($request, $validatedData);

            // Find the employee
            $employee = User::findOrFail($employee_id);

            // Update the employee with validated data
            $employee->update($validatedData);
            $employee->refresh();

            // Redirect back with a success message
            return redirect()->route('annuaire.depart', $employee->service)->with('succes', 'Informations modifiées avec succès');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Error lors de la modification, veuillez vérifié les Information saisi');
        }
    }

    public function storeEmployee(Request $request)
    {
        // Validate the incoming request
        try {
            $validatedData = $request->validate([
                'nom' => 'required|string|max:255',
                'prénom' => 'required|string|max:255',
                'email' => 'nullable|string|email|max:255|unique:users',
                'matricule' => 'required|string|max:50|unique:users',
                'fonction' => 'string|max:255',
                'service' => 'required|string|max:255',
                'type' => 'required|string|max:255',
                'solde_conge' => 'max:100',
                'responsable_hiarchique' => 'nullable|string|max:255',
                'directeur' => 'nullable|string|max:255',
                'password' => 'required|string|min:6|confirmed',
            ]);

            // Create the new employee
            $user = new User();
            $user->nom = $validatedData['nom'];
            $user->prénom = $validatedData['prénom'];
            $user->email = $validatedData['email'];
            $user->matricule = $validatedData['matricule'];
            $user->fonction = $validatedData['fonction'];
            $user->service = $validatedData['service'];
            $user->type = $validatedData['type'];
            $user->solde_conge = $validatedData['solde_conge'] ?? 0;
            $user->responsable_hiarchique = $validatedData['responsable_hiarchique'] ?? null;
            $user->directeur = $validatedData['directeur'] ?? null;
            $user->password = bcrypt($validatedData['password']);
            $user->save();

            return redirect()->route('annuaire.depart', $validatedData['service'])->with('succes', 'Employee crée avec succès.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la création vouliez ressayer plus tard! <br>'.$e->getMessage());
        }
    }


    public function destroyEmp($employee_id)
    {
        try {
            $employee = User::findOrFail($employee_id);
            $depart = $employee->service;
            $employee->delete();
    
            return redirect()->route('annuaire.depart', $depart)->with('succes', 'Employee Supprimé avec succès!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Error lors de la Suppression <br>' . $e->getMessage());
        }
    }

    public function changePassword($employee_id, Request $request){
        try{
            $validatedData = $request->validate([
                'new_password'=> 'required|min:8|max:16',
                'confirm_new_password'=> 'required|same:new_password',
            ]);
            $user = User::findOrFail($employee_id);
            $user->update([
                'password'=> bcrypt($validatedData['new_password']),
            ]);
            return redirect()->back()->with('succes', 'Mot de passe changé avec succès.');
        }catch (Exception $e) {
            return redirect()->back()->withInput()->with('error',   'Erreur lors de la modification'.$e->getMessage());
        }
    }

    public function storeDepart(Request $request){
        try {
            
            $validatedData = $request->validate([
                'nomService' => 'required|string|max:255',
            ]);
            DB::table('services')->insert([
                'nomService' => $validatedData['nomService']
            ]);
            return redirect()->back()->with('succes', 'Département crée avec succès.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Un erreur ce produit lors de la création.' . $e->getMessage());
        }
    }
public function uploadFile(Request $request, $department)
{
    abort_unless(auth()->user()->getAccessibleServices()->contains($department), 403);
    $request->validate([
        'document_files' => 'required|array',
        'document_files.*' => 'file|mimes:pdf,doc,docx,jpg,png|max:5120',
        'document_type' => 'required|string|max:255',
        'document_description' => 'nullable|string',
    ]);

    try {
        $existingFiles = UploadedFile::where('department', $department)
            ->pluck('original_name')
            ->toArray();

        $uploadedCount = 0;
        $skippedFiles = [];

        foreach ($request->file('document_files') as $file) {
            $originalName = $file->getClientOriginalName();
            
            if (in_array($originalName, $existingFiles)) {
                $skippedFiles[] = $originalName;
                continue; // Skip les fichiers existants
            }

            $fileName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME))
                       . '_' . time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();

            $path = $file->storeAs('documents/' . $department, $fileName, 'public');

            UploadedFile::create([
                'original_name' => $originalName,
                'path' => $path,
                'type' => $request->document_type,
                'description' => $request->document_description,
                'department' => $department,
                'user_id' => auth()->id()
            ]);

            $uploadedCount++;
        }

        // Préparer le message de réponse
        $message = '';
        if ($uploadedCount > 0) {
            $message = $uploadedCount . ' fichier(s) uploadé(s) avec succès!';
            if (!empty($skippedFiles)) {
                $message .= ' (Fichiers ignorés car existants: ' . implode(', ', $skippedFiles) . ')';
            }
        } else {
            $message = 'Aucun nouveau fichier à uploader (tous les fichiers existent déjà)';
        }

        // Retourner une réponse JSON
        return response()->json([
            'success' => $uploadedCount > 0,
            'message' => $message,
            'uploaded_count' => $uploadedCount,
            'skipped_files' => $skippedFiles
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        // Erreurs de validation
        $errors = [];
        foreach ($e->errors() as $field => $messages) {
            $errors[] = implode(', ', $messages);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Erreurs de validation: ' . implode(' | ', $errors)
        ], 422);

    } catch (\Exception $e) {
        // Autres erreurs
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'upload: ' . $e->getMessage()
        ], 500);
    }
}
}

