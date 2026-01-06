<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\DepartmentAssignment;
use App\Models\User; 
use Illuminate\Support\Facades\DB;
use thiagoalessio\TesseractOCR\TesseractOCR;
use App\Models\Service; // Add this line
use Smalot\PdfParser\Parser;
use ZipArchive;
use Barryvdh\DomPDF\Facade\Pdf;
class FileController extends Controller
{


    public function index()
    {
        $user = auth()->user();

        // Récupérer tous les services et utilisateurs pour le modal (seulement pour RH)
        $allServices = collect();
        $allUsers = collect();
        
        if ($user->isRh()) {
            $allServices = Service::whereNotNull('nomService')
                ->where('nomService', '!=', '')
                ->orderBy('nomService', 'asc')
                ->get();
                
            $allUsers = User::orderBy('nom', 'asc')
                ->orderBy('prénom', 'asc')
                ->get();
        }

        if ($user->isRh()) {
            // RH sees all departments
            $departments = DB::table('services')
                ->where('nomService', '!=', '')
                ->whereNotNull('nomService')
                ->orderBy('nomService', 'asc')
                ->pluck('nomService');

            return view('files.index', compact('departments', 'allServices', 'allUsers'));
        }

        if ($user->isResponsable()) {
            // Responsable sees only their allowed departments
            $allowedDepartments = ['administration_RH', 'Comptabiliter','Achat',];
            
            $departments = DB::table('services')
                ->whereIn('nomService', $allowedDepartments)
                ->orderBy('nomService', 'asc')
                ->pluck('nomService');
                
            return view('files.index', compact('departments', 'allServices', 'allUsers'));
        }

        if ($user->isAchat()) {
            $allowedDepartments = ['achat'];
            
            $departments = DB::table('services')
                ->whereIn('nomService', $allowedDepartments)
                ->orderBy('nomService', 'asc')
                ->pluck('nomService');
                
            return view('files.index', compact('departments', 'allServices', 'allUsers'));
        }

        if ($user->isQuality()) {
            // Quality sees their department and controle_qualite
            $allowedDepartments = [$user->service, 'controle_qualite'];
            
            $departments = DB::table('services')
                ->whereIn('nomService', $allowedDepartments)
                ->orderBy('nomService', 'asc')
                ->pluck('nomService');
                
            return view('files.index', compact('departments', 'allServices', 'allUsers'));
        }

        if ($user->isFinance()) {
            // Finance sees their department, comptabilite, and budget
            $allowedDepartments = [$user->service, 'Comptabiliter', 'budget'];
            
            $departments = DB::table('services')
                ->whereIn('nomService', $allowedDepartments)
                ->orderBy('nomService', 'asc')
                ->pluck('nomService');
                
            return view('files.index', compact('departments', 'allServices', 'allUsers'));
        }

        if ($user->isCommande()) {
            // Commande department specific access
            $allowedDepartments = [$user->service, 'achat', 'logistique'];
            
            $departments = DB::table('services')
                ->whereIn('nomService', $allowedDepartments)
                ->orderBy('nomService', 'asc')
                ->pluck('nomService');
                
            return view('files.index', compact('departments', 'allServices', 'allUsers'));
        }

        if ($user->isComptabilite()) {
            // Comptabilite department specific access
            $allowedDepartments = [$user->service, 'finance', 'budget'];
            
            $departments = DB::table('services')
                ->whereIn('nomService', $allowedDepartments)
                ->orderBy('nomService', 'asc')
                ->pluck('nomService');
                
            return view('files.index', compact('departments', 'allServices', 'allUsers'));
        }

        if ($user->isLogistique()) {
            // Logistique department specific access
            $allowedDepartments = [$user->service, 'achat', 'commandes'];
            
            $departments = DB::table('services')
                ->whereIn('nomService', $allowedDepartments)
                ->orderBy('nomService', 'asc')
                ->pluck('nomService');
                
            return view('files.index', compact('departments', 'allServices', 'allUsers'));
        }

        if ($user->isSystemInformatique()) {
            // System Informatique sees all departments
            $departments = DB::table('services')
                ->where('nomService', '!=', '')
                ->whereNotNull('nomService')
                ->orderBy('nomService', 'asc')
                ->pluck('nomService');

            return view('files.index', compact('departments', 'allServices', 'allUsers'));
        }

        // Default for other users - redirect to their own department
        return redirect()->route('files.department', ['department' => str_replace(' ', '_', $user->service)]);
    }
    public function createDepartment(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:services,nomService',
        'description' => 'nullable|string'
    ]);

    try {
        $department = Service::create([
            'nomService' => $request->name,
            'description' => $request->description ?? 'Département créé automatiquement'
        ]);

        // Si c'est une requête AJAX, retourner JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Département créé avec succès!',
                'department' => $department
            ]);
        }

        return redirect()->back()->with('success', 'Département créé avec succès!');
        
    } catch (\Exception $e) {
        Log::error('Erreur création département: ' . $e->getMessage());
        
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création: ' . $e->getMessage()
            ], 500);
        }
        
        return redirect()->back()->with('error', 'Erreur lors de la création: ' . $e->getMessage());
    }
}
public function assignDepartment(Request $request)
{
    // Validation conditionnelle
    $rules = [
        'department_id' => 'required|string',
        'assignment_type' => 'required|in:services,users'
    ];

    // Ajout des règles conditionnelles
    if ($request->assignment_type === 'services') {
        $rules['services'] = 'required|array';
        $rules['services.*'] = 'string';
    } else {
        $rules['users'] = 'required|array';
        $rules['users.*'] = 'integer|exists:users,id';
    }

    if ($request->department_id === 'new_department') {
        $rules['new_department_name'] = 'required|string|max:255|unique:services,nomService';
    }

    $validatedData = $request->validate($rules);

    try {
        $departmentId = $request->department_id;
        
        // Création d'un nouveau département si nécessaire
        if ($departmentId === 'new_department') {
            $newDepartment = Service::create([
                'nomService' => $request->new_department_name,
                'description' => 'Département créé lors de l\'affectation'
            ]);
            $departmentId = $newDepartment->nomService;
        }
        
        // Affectation par services
        if ($request->assignment_type === 'services') {
            foreach ($request->services as $serviceName) {
                $combinedDepartmentName = $departmentId . '-' . $serviceName;
                
                Service::firstOrCreate([
                    'nomService' => $combinedDepartmentName
                ], [
                    'description' => 'Département combiné: ' . $departmentId . ' + ' . $serviceName
                ]);
                
                $this->assignDepartmentToServices($combinedDepartmentName, [$serviceName]);
            }
            $message = 'Services affectés avec succès !';
        } 
        // Affectation par utilisateurs
        else {
            foreach ($request->users as $userId) {
                $user = User::findOrFail($userId);
                $combinedDepartmentName = $departmentId . '-' . str_replace(' ', '_', $user->nom . '_' . $user->prénom);
                
                Service::firstOrCreate([
                    'nomService' => $combinedDepartmentName
                ], [
                    'description' => 'Département combiné: ' . $departmentId . ' + ' . $user->nom . ' ' . $user->prénom
                ]);
                
                $this->assignDepartmentToUsers($combinedDepartmentName, [$userId]);
            }
            $message = 'Utilisateurs affectés avec succès !';
        }
        
        return redirect()->back()->with('success', $message);
        
    } catch (\Exception $e) {
        Log::error('Erreur affectation département: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage());
    }
}
private function assignDepartmentToServices($departmentId, $serviceNames)
{
    foreach ($serviceNames as $serviceName) {
        // Récupérer tous les utilisateurs de ce service par nom de service
        $users = User::where('service', $serviceName)->get();
        
        foreach ($users as $user) {
            // Créer ou mettre à jour l'affectation
            DepartmentAssignment::updateOrCreate([
                'user_id' => $user->id,
                'department_name' => $departmentId
            ], [
                'assigned_by' => auth()->id(),
                'assigned_at' => now()
            ]);
        }
    }
}

private function assignDepartmentToUsers($departmentId, $userIds)
{
    foreach ($userIds as $userId) {
        // Créer ou mettre à jour l'affectation
        DepartmentAssignment::updateOrCreate([
            'user_id' => $userId,
            'department_name' => $departmentId
        ], [
            'assigned_by' => auth()->id(),
            'assigned_at' => now()
        ]);
    }
}
public function getUsersByDepartment($department)
{
    $users = User::where('service', $department)
                ->orderBy('nom')
                ->get(['id', 'nom', 'prénom', 'email', 'fonction']);
    
    return response()->json($users);
}
    // Fichiers par département
    public function showDepartment($department)
    {
        $user = auth()->user();
        $department = str_replace('-', '_', $department);

        if (!$user->getAccessibleServices()->contains($department)) {
            abort(403, 'Accès non autorisé à ce département');
        }

        $files = UploadedFile::where('department', $department)
                 ->when(!$user->canSeeAllFiles(), fn($q) => $q->where('user_id', $user->id))
                 ->with('user')
                 ->get();

        $existingFiles = UploadedFile::where('department', $department)
            ->pluck('original_name')
            ->toArray();

        return view('files.showDepartement', [
            'files' => $files,
            'currentDepartment' => $department,
            'existingFiles' => $existingFiles
        ]);
    }

    


public function storeDepart(Request $request)
{
    $request->validate([
        'nomService' => 'required|string|max:255|unique:services,nomService',
        'description' => 'nullable|string'
    ]);

    try {
        $department = Service::create([
            'nomService' => $request->nomService,
            'description' => $request->description
        ]);

        return redirect()->back()->with('success', 'Département créé avec succès!');
    } catch (\Exception $e) {
        Log::error('Erreur création département: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Erreur lors de la création: ' . $e->getMessage());
    }
}
  
    
    

    public function removeDepartmentAssignment(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'department_name' => 'required|string'
        ]);

        DepartmentAssignment::where('user_id', $request->user_id)
            ->where('department_name', $request->department_name)
            ->delete();

        return redirect()->back()->with('success', 'Affectation supprimée avec succès.');
    }

    public function getDepartmentAssignments($department)
    {
        $assignments = DepartmentAssignment::where('department_name', $department)
            ->with(['user', 'assignedBy'])
            ->get();

        return response()->json($assignments);
    }

    /**
     * Récupérer les utilisateurs d'un département
     */
    public function getDepartmentUsers($department)
    {
        $user = auth()->user();
        
        // Vérifier les permissions
        if (!$user->isRh() && !$user->isResponsable() && !$user->isSystemInformatique()) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        try {
            $users = collect();

            // 1. Récupérer les utilisateurs dont le service correspond au département
            $serviceUsers = User::where('service', $department)
                ->select('id', 'nom', 'prénom', 'email', 'fonction', 'service', 'type')
                ->get()
                ->map(function($user) {
                    $user->assignment_type = 'Service principal';
                    return $user;
                });

            // 2. Récupérer les utilisateurs affectés via DepartmentAssignment
            $assignedUsers = DepartmentAssignment::where('department_name', $department)
                ->with(['user' => function($query) {
                    $query->select('id', 'nom', 'prénom', 'email', 'fonction', 'service', 'type');
                }])
                ->get()
                ->map(function($assignment) {
                    $user = $assignment->user;
                    if ($user) {
                        $user->assignment_type = 'Affectation spéciale';
                        return $user;
                    }
                    return null;
                })
                ->filter();

            // 3. Fusionner les résultats en évitant les doublons
            $users = $serviceUsers->merge($assignedUsers)->unique('id');

            // 4. Trier par nom
            $users = $users->sortBy('nom')->values();

            return response()->json([
                'success' => true,
                'users' => $users,
                'total' => $users->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des utilisateurs du département: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du chargement'], 500);
        }
    }

    /**
     * Récupérer le nombre d'utilisateurs d'un département
     */
    public function getDepartmentUsersCount($department)
    {
        try {
            // Compter les utilisateurs du service
            $serviceUsersCount = User::where('service', $department)->count();

            // Compter les utilisateurs affectés (en évitant les doublons)
            $assignedUsersIds = DepartmentAssignment::where('department_name', $department)
                ->pluck('user_id')
                ->toArray();

            // Récupérer les IDs des utilisateurs du service
            $serviceUsersIds = User::where('service', $department)
                ->pluck('id')
                ->toArray();

            // Fusionner et éliminer les doublons
            $allUserIds = array_unique(array_merge($serviceUsersIds, $assignedUsersIds));
            $totalCount = count($allUserIds);

            return response()->json([
                'success' => true,
                'count' => $totalCount
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors du comptage des utilisateurs: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du comptage'], 500);
        }
    }

public function showByType($type) 
{
    $user = auth()->user();
    $departments = $user->getAccessibleServices()->sort()->values();

    $selectedDepartment = request()->input('department');
    
    if (empty($selectedDepartment) || !$departments->contains($selectedDepartment)) {
        $selectedDepartment = $departments->first();
    }
    
    $query = UploadedFile::withTrashed()
                ->where('type', $type)
                ->where('department', $selectedDepartment);
    
    if (!$user->canSeeAllFiles()) {
        $query->where('user_id', $user->id);
    }
    
    $files = $query->orderBy('created_at', 'desc')->get();
    
    return view('files.showType', [
        'files' => $files,
        'type' => $type,
        'selectedDepartment' => $selectedDepartment,
        'departments' => $departments,
        'filesCount' => $files->count()
    ]);
}
// In User.php model
public function getAllowedDepartments()
{
    if ($this->isRH()) {
        return Service::pluck('nomService')->toArray();
    }
    if ($this->isResponsable()) {
        return ['administration_RH', 'Comptabiliter'];
    }
    return [$this->service];
}

    // Détail d'un fichier
    public function showFile(UploadedFile $file)
    {
        return view('files.showFile', compact('file'));
    }

    // Formulaire d'édition
    public function edit(UploadedFile $file)
    {
        return view('files.editFile', compact('file'));
    }

    // Mise à jour du fichier
    public function update(Request $request, UploadedFile $file)
    {
        $request->validate([
            'description' => 'nullable|string|max:255',
            'type' => 'required|string'
        ]);

        $file->update($request->only(['description', 'type']));
        
        return redirect()->route('files.show', $file->id)
                         ->with('success', 'Fichier mis à jour');
    }

    // Soft delete
  public function destroy(UploadedFile $file)
    {
        $file->delete();
        return back()->with('success', 'Fichier archivé avec succès.');
    }

    // Restaurer un fichier archivé
    public function restore($id)
    {
        $file = UploadedFile::withTrashed()->findOrFail($id);

        if ($file->trashed()) {
            $file->restore();
            return back()->with('success', 'Fichier restauré avec succès.');
        }

        return back()->with('info', 'Ce fichier n’était pas archivé.');
    }
// Controller Method

public function downloadPdf($type)
{
    if (auth()->user()->isRh()) {
        $files = UploadedFile::withTrashed()
            ->where('type', $type)
            ->get();
    } else {
        $files = UploadedFile::withTrashed()
            ->where('type', $type)
            ->where('user_id', auth()->id())
            ->get();
    }

    $pdf = Pdf::loadView('files.pdf', [
        'type' => $type,
        'files' => $files
    ]);

    return $pdf->download("fichiers_{$type}.pdf");
}

public function viewSingle($id)
{
    $file = UploadedFile::findOrFail($id);
    $path = storage_path('app/public/' . $file->path);
    
    return response()->file($path);
}

public function downloadSingle($id)
{
    $file = UploadedFile::findOrFail($id);
    $path = storage_path('app/public/' . $file->path);
    
    return response()->download($path, $file->original_name);
}

 public function downloadZip($type)
{
    $user = auth()->user();
    $zipFileName = "fichiers_{$type}_".now()->format('Ymd_His').'.zip';
    $zipPath = storage_path('app/public/temp/'.$zipFileName);
    
    // Créer le répertoire temp s'il n'existe pas
    if (!file_exists(storage_path('app/public/temp'))) {
        mkdir(storage_path('app/public/temp'), 0755, true);
    }

    $zip = new \ZipArchive();
    if ($zip->open($zipPath, \ZipArchive::CREATE) === TRUE) {
        $files = UploadedFile::where('type', $type)
                 ->when(!$user->isRH(), function($query) use ($user) {
                     return $query->where('user_id', $user->id);
                 })
                 ->get();
        
        foreach ($files as $file) {
            $filePath = storage_path('app/public/'.$file->path);
            if (file_exists($filePath)) {
                $zip->addFile($filePath, $file->original_name);
            }
        }
        
        $zip->close();
        
        return response()->download($zipPath)
             ->deleteFileAfterSend(true);
    }
    
    return back()->with('error', 'Impossible de créer le fichier ZIP');
}

 public function ocrFile(UploadedFile $file, Request $request)
    {
        if ($request->isMethod('post')) {
            try {
                $filePath = storage_path('app/public/' . $file->path);
                $fileExtension = strtolower(pathinfo($file->path, PATHINFO_EXTENSION));
                
                if ($fileExtension === 'pdf') {
                    $fullText = $this->processPdf($filePath);
                } else {
                    $fullText = $this->processImage($filePath);
                }
                
                $documentType = $this->detectDocumentType($fullText);
                
                return view('files.ocr', [
                    'text' => $fullText,
                    'file' => $file,
                    'documentType' => $documentType,
                    'success' => 'OCR completed successfully'
                ]);
                
            } catch (\Exception $e) {
                Log::error('OCR Error: ' . $e->getMessage());
                return back()->with('error', "OCR failed: " . $e->getMessage());
            }
        }
        
        return view('files.ocr', compact('file'));
    }
    

private function convertPdfToImages($pdfPath)
{
    try {
        // Installer Imagick si ce n'est pas déjà fait
        if (!extension_loaded('imagick')) {
            throw new \Exception("L'extension Imagick n'est pas installée");
        }

        $imagick = new \Imagick();
        $imagick->setResolution(300, 300);
        $imagick->readImage($pdfPath);
        
        $imagePaths = [];
        $outputDir = storage_path('app/public/temp_pdf_images');
        
        if (!file_exists($outputDir)) {
            mkdir($outputDir, 0755, true);
        }
        
        foreach ($imagick as $i => $page) {
            $page->setImageFormat('png');
            $imagePath = $outputDir . '/page_' . ($i + 1) . '.png';
            $page->writeImage($imagePath);
            $imagePaths[] = $imagePath;
        }
        
        return $imagePaths;
        
    } catch (\Exception $e) {
        Log::error('PDF conversion error: ' . $e->getMessage());
        throw new \Exception("Échec de conversion PDF en images: " . $e->getMessage());
    }
}
   private function detectDocumentType($text)
{
    $text = strtolower($text);
    
    // Détection CNSS améliorée (français + arabe)
    if (preg_match('/cnss|c\.n\.s\.s|ضمان اجتماعي|الضمان الاجتماعي|الوطنية للضمان الاجتماعي/i', $text)) {
        return 'CNSS';
    }
    
    // Détection Bon de Commande
    if (str_contains($text, 'bon de commande') || str_contains($text, 'bc') || preg_match('/بون دي كوموند/i', $text)) {
        return 'BC';
    }
    
    // Détection Bon de Réception
    if (str_contains($text, 'bon de réception') || str_contains($text, 'br') || preg_match('/بون دي روسيبسيون/i', $text)) {
        return 'BR';
    }
    
    // Détection CV
    if (str_contains($text, 'curriculum vitae') || str_contains($text, 'cv') || preg_match('/سيرة ذاتية/i', $text)) {
        return 'CV';
    }
    
    // Détection Facture
    if (str_contains($text, 'facture') || str_contains($text, 'invoice') || preg_match('/فاتورة/i', $text)) {
        return 'Facture';
    }
    
    // Détection Contrôle de Vie (spécifique CNSS)
    if (preg_match('/contrôle de vie|مراقبة الحياة/i', $text)) {
        return 'CNSS Contrôle de Vie';
    }
    
    // Détection Attestation
    if (str_contains($text, 'attestation') || preg_match('/شهادة|تأشيرة/i', $text)) {
        return 'Attestation';
    }
    
    return 'Autre';
}

    private function cleanOcrText($text)
    {
        // Correction des caractères mal reconnus
        $replacements = [
            '/\!/' => 'i',
            '/ï/' => 'i',
            '/E+/' => 'E',
            '/\b(\w)\s+(\w)\b/' => '$1$2'  // Joint les mots séparés
        ];
        
        foreach ($replacements as $pattern => $replacement) {
            $text = preg_replace($pattern, $replacement, $text);
        }
        
        // Nettoyage des espaces
        $text = preg_replace('/\s+/', ' ', $text);
        $text = preg_replace('/(\n\s*){2,}/', "\n\n", $text);
        
        // Structuration des diagrammes UML
        if (preg_match('/diagram/i', $text)) {
            $text = $this->formatUmlText($text);
        }
        
        return trim($text);
    }
    
    private function formatUmlText($text)
    {
        // Détection des acteurs
        $text = preg_replace_callback(
            '/([A-Z][a-z]+)(?=\s*->)/', 
            function($matches) {
                return "\nACTEUR: " . strtoupper($matches[1]);
            }, 
            $text
        );
        
        // Détection des cas d'utilisation
        $text = preg_replace('/->\s*([A-Za-z]+)/', " -> CAS D'UTILISATION: $1", $text);
        
        return $text;
    }
    
    private function createOcrUserWordsFile()
    {
        $contents = <<<EOT
diagramme
véhicule
chauffeur
mission
entretien
trajet
gestionnaire
EOT;
        
        Storage::put('ocr_user_words.txt', $contents);
    }
    
   private function processImage($imagePath)
    {
        try {
            $tempImagePath = $this->preprocessImageWithGD($imagePath);
            $text = (new TesseractOCR($tempImagePath))
                ->executable('C:\Program Files\Tesseract-OCR\tesseract.exe')
                ->tessdataDir('C:\Program Files\Tesseract-OCR\tessdata')
                ->lang('fra+ara')
                ->psm(6)
                ->run();
            
            unlink($tempImagePath);
            return $this->cleanOcrText($text);
            
        } catch (\Exception $e) {
            throw new \Exception("Image processing failed: " . $e->getMessage());
        }
    }
     
    private function preprocessImageWithGD($imagePath)
{
    try {
        // Vérifier d'abord si le fichier existe
        if (!file_exists($imagePath)) {
            throw new \Exception("Le fichier image n'existe pas: " . $imagePath);
        }

        // Créer un nom de fichier temporaire
        $tempPath = storage_path('app/public/temp_ocr_' . time() . '.png');
        
        // Détecter le type d'image avec vérification d'erreur
        $imageInfo = @getimagesize($imagePath);
        if ($imageInfo === false) {
            throw new \Exception("Impossible de déterminer le type d'image");
        }
        
        $mimeType = $imageInfo['mime'] ?? null;
        if (!$mimeType) {
            throw new \Exception("Type MIME de l'image non reconnu");
        }
        
        // Créer l'image selon son type avec gestion des erreurs
        switch ($mimeType) {
            case 'image/jpeg':
                $image = @imagecreatefromjpeg($imagePath);
                break;
            case 'image/png':
                $image = @imagecreatefrompng($imagePath);
                break;
            case 'image/gif':
                $image = @imagecreatefromgif($imagePath);
                break;
            default:
                throw new \Exception("Format d'image non supporté: " . $mimeType);
        }

        if ($image === false) {
            throw new \Exception("Échec de la création de l'image à partir du fichier");
        }
        
        // Convertir en noir et blanc
        if (!imagefilter($image, IMG_FILTER_GRAYSCALE)) {
            Log::warning("Échec de la conversion en noir et blanc");
        }
        
        // Augmenter le contraste
        if (!imagefilter($image, IMG_FILTER_CONTRAST, -50)) {
            Log::warning("Échec de l'augmentation du contraste");
        }
        
        // Réduire le bruit
        for ($i = 0; $i < 3; $i++) {
            imagefilter($image, IMG_FILTER_SMOOTH, 5);
        }
        
        // Enregistrer l'image traitée
        if (!imagepng($image, $tempPath)) {
            throw new \Exception("Échec de l'enregistrement de l'image traitée");
        }
        
        imagedestroy($image);
        
        return $tempPath;
        
    } catch (\Exception $e) {
        // Nettoyer les ressources en cas d'erreur
        if (isset($image) && is_resource($image)) {
            imagedestroy($image);
        }
        if (isset($tempPath) && file_exists($tempPath)) {
            @unlink($tempPath);
        }
        
        Log::error('Image processing error: ' . $e->getMessage());
        throw new \Exception("Erreur de traitement d'image: " . $e->getMessage());
    }
}
private function processPdf($pdfPath) {
    try {
        $parser = new Parser();
        $pdf = $parser->parseFile($pdfPath);
        $text = $pdf->getText();
        return $this->cleanOcrText($text);
    } catch (\Exception $e) {
        throw new \Exception("PDF parsing failed: " . $e->getMessage());
    }
}
public function storeScanned(Request $request, $department)
{
    $validated = $request->validate([
        'document_type' => 'required|string|in:Facture,BC,BR,CNSS,CV,Autre',
        'scanned_file' => 'required|string',
        'document_description' => 'nullable|string'
    ]);

    try {
        // Sauvegarder le fichier
        $fileData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $validated['scanned_file']));
        $fileName = 'documents/'.$department.'/scan_'.time().'.jpg';
        Storage::put($fileName, $fileData);

        // Créer l'entrée en base de données
        $document = new Document([
            'type' => $validated['document_type'],
            'file_path' => $fileName,
            'department' => $department,
            'description' => $validated['document_description'],
            'ocr_text' => $request->input('full_text', '')
        ]);
        
        $document->save();

        return redirect()->back()->with('success', 'Document scanné enregistré avec succès');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Erreur d\'enregistrement: '.$e->getMessage());
    }
}
// AJOUTEZ CES MÉTHODES À VOTRE CONTRÔLEUR EXISTANT

public function searchInFiles(Request $request, $department = null)
{
    $searchTerm = $request->get('search', '');
    $results = [];

    if (!empty($searchTerm) && strlen($searchTerm) >= 3) {
        try {
            $query = UploadedFile::query();
            
            if ($department && $department !== 'all') {
                $query->where('department', $department);
            }
            
            // Rechercher dans les noms de fichiers ET le texte OCR
            $allResults = $query->where(function($q) use ($searchTerm) {
                $q->where('original_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('ocr_text', 'LIKE', "%{$searchTerm}%");
            })->get();

            foreach ($allResults as $file) {
                $matchType = '';
                $excerpt = '';
                
                if (stripos($file->original_name, $searchTerm) !== false) {
                    $matchType = 'Nom du fichier';
                    $excerpt = $file->original_name;
                } elseif (!empty($file->ocr_text) && stripos($file->ocr_text, $searchTerm) !== false) {
                    $matchType = 'Contenu OCR';
                    $excerpt = $this->getExcerpt($file->ocr_text, $searchTerm);
                }

                $results[] = [
                    'id' => $file->id,
                    'original_name' => $file->original_name,
                    'type' => $file->type,
                    'department' => $file->department,
                    'path' => $file->path,
                    'match_type' => $matchType,
                    'excerpt' => $excerpt,
                    'created_at' => $file->created_at->format('d/m/Y H:i'),
                    'file_url' => asset('storage/' . $file->path),
                    'has_ocr' => !empty($file->ocr_text)
                ];
            }

        } catch (\Exception $e) {
            Log::error('Search error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur de recherche'], 500);
        }
    }

    return response()->json([
        'success' => true,
        'results' => $results,
        'count' => count($results),
        'search_term' => $searchTerm
    ]);
}

private function getExcerpt($text, $searchTerm, $contextLength = 100)
{
    $position = stripos($text, $searchTerm);
    if ($position === false) {
        return substr($text, 0, $contextLength) . '...';
    }

    $start = max(0, $position - $contextLength / 2);
    $excerpt = substr($text, $start, $contextLength);
    
    if ($start > 0) {
        $excerpt = '...' . $excerpt;
    }
    if ($start + $contextLength < strlen($text)) {
        $excerpt .= '...';
    }

    $excerpt = preg_replace('/(' . preg_quote($searchTerm, '/') . ')/i', '<mark>$1</mark>', $excerpt);
    return $excerpt;
}

public function processOcrForFile($fileId)
{
    try {
        $file = UploadedFile::findOrFail($fileId);
        $filePath = storage_path('app/public/' . $file->path);
        
        if (!file_exists($filePath)) {
            throw new \Exception("Fichier non trouvé");
        }

        $fileExtension = strtolower(pathinfo($file->path, PATHINFO_EXTENSION));
        
        if ($fileExtension === 'pdf') {
            $fullText = $this->processPdf($filePath);
        } elseif (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])) {
            $fullText = $this->processImage($filePath);
        } else {
            throw new \Exception("Format non supporté pour l'OCR");
        }
        
        // Sauvegarder le texte OCR
        $file->update([
            'ocr_text' => $fullText,
            'ocr_processed_at' => now()
        ]);
        
        $documentType = $this->detectDocumentType($fullText);
        
        return response()->json([
            'success' => true,
            'text' => $fullText,
            'document_type' => $documentType,
            'message' => 'OCR traité avec succès'
        ]);
        
    } catch (\Exception $e) {
        Log::error('OCR error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Erreur OCR: ' . $e->getMessage()], 500);
    }
}

public function batchProcessOcr(Request $request, $department)
{
    try {
        $query = UploadedFile::query();
        
        if ($department !== 'all') {
            $query->where('department', $department);
        }
        
        $files = $query->whereNull('ocr_text')->get();
        
        $processed = 0;
        $errors = [];
        
        foreach ($files as $file) {
            try {
                $filePath = storage_path('app/public/' . $file->path);
                $fileExtension = strtolower(pathinfo($file->path, PATHINFO_EXTENSION));
                
                if ($fileExtension === 'pdf') {
                    $fullText = $this->processPdf($filePath);
                } elseif (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])) {
                    $fullText = $this->processImage($filePath);
                } else {
                    continue;
                }
                
                $file->update([
                    'ocr_text' => $fullText,
                    'ocr_processed_at' => now()
                ]);
                $processed++;
                
            } catch (\Exception $e) {
                $errors[] = $file->original_name . ': ' . $e->getMessage();
            }
        }
        
        return response()->json([
            'success' => true,
            'processed' => $processed,
            'total' => $files->count(),
            'errors' => $errors,
            'message' => "OCR traité pour {$processed} fichiers"
        ]);
        
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()], 500);
    }
}

    // Vos autres méthodes...

public function store(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:pdf|max:2048',
        'type' => 'required',
        'department' => 'required'
    ]);

    $file = $request->file('file');
    $originalName = $file->getClientOriginalName();
    $path = $file->store('pdfs', 'public'); // Stocke dans storage/app/public/pdfs

    UploadedFile::create([
        'original_name' => $originalName,
        'path' => $path,
        'type' => $request->type,
        'department' => $request->department,
        'user_id' => auth()->id()
    ]);

    return back()->with('success', 'Fichier PDF enregistré avec succès');
}
}
