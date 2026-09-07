<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'prénom',
        'matricule',
        'fonction',
        'service',
        'type',
        'solde_conge',
        'responsable_hiarchique',
        'directeur',
        'email',
        'password',
    ];

    // Relations pour les affectations de département
    public function departmentAssignments()
    {
        return $this->hasMany(DepartmentAssignment::class);
    }

    public function assignedDepartments()
    {
        return $this->departmentAssignments()->pluck('department_name');
    }

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }
    
    public function hasDemandes()
    {
        return $this->demandes()->where('type', 'Demande Congé')->whereNotIn('status', ['Validé', 'Refusé'])->exists();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    
    public function isAdmin(){
        return $this->type === 'administrateur';
    }
    
    //check with arg and without if not need to (current user by default)
    
  // Dans votre modèle User.php, remplacez la méthode isRH par :
public function isRH($specificId = null){
    if($specificId !== null){
        $user = User::find($specificId);
        return $user && ($user->type === 'IT' || $user->type === 'RH' || $user->type === 'administration_RH');
    } else {
        return $this->type === 'IT' || $this->type === 'RH' || $this->type === 'administration_RH';
    }
}

// Only one isRh method should exist
// Removed duplicate isRh method to prevent redeclaration error.

    public function isAchat($specificId = null){
        if ($specificId !== null) {
            $user = User::find($specificId);
            return $user && $user->type === 'Achat';
        }
        return $this->type === 'Achat';
    }

    public function isQuality($specificId = null){
        if ($specificId !== null) {
            $user = User::find($specificId);
            return $user && $user->type === 'quality';
        }
        return $this->type === 'quality';
    }

    public function isCommande($specificId = null){
        if ($specificId !== null) {
            $user = User::find($specificId);
            return $user && $user->type === 'commande';
        }
        return $this->type === 'commande';
    }

    public function isComptabilite($specificId = null){
        if ($specificId !== null) {
            $user = User::find($specificId);
            return $user && $user->type === 'comptabilite';
        }
        return $this->type === 'comptabilite';
    }

    public function isRecouvrement($specificId = null){
        if ($specificId !== null) {
            $user = User::find($specificId);
            return $user && $user->type === 'recouvrement';
        }
        return $this->type === 'recouvrement';
    }

    public function isLogistique($specificId = null){
        if ($specificId !== null) {
            $user = User::find($specificId);
            return $user && $user->type === 'logistique';
        }
        return $this->type === 'logistique';
    }

    public function isFinance($specificId = null){
        if ($specificId !== null) {
            $user = User::find($specificId);
            return $user && $user->type === 'finance';
        }
        return $this->type === 'finance';
    }

    public function isTrisorie($specificId = null){
        if ($specificId !== null) {
            $user = User::find($specificId);
            return $user && $user->type === 'trisorie';
        }
        return $this->type === 'trisorie';
    }

    public function isSystemInformatique($specificId = null){
        if ($specificId !== null) {
            $user = User::find($specificId);
            return $user && $user->type === 'system informatique';
        }
        return $this->type === 'system informatique';
    }

    public function isResponsable($specificId = null){
        if($specificId !== null){
            $user = User::find($specificId);
            return $user && $user->type === 'responsable';
        } else {
            return $this->type === 'responsable';
        }
    }  
    
    public function isDirecteur($specificId = null){
        if($specificId !== null){
            $user = User::find($specificId);
            return $user && $user->type === 'directeur';
        } else {
            return $this->type === 'directeur';
        }
    }

    public function isOuvrier($specificId = null){
        if($specificId !== null){
            $user = User::find($specificId);
            return $user && $user->type === 'ouvrier';
        } else {
            return $this->type === 'ouvrier';
        }
    }

    public function deleteProfilePicture()
    {
        if ($this->profile_picture) {
            // Delete the profile picture file from storage
            Storage::delete('profiles_imgs/' . $this->profile_picture);
            
            // Remove the profile picture path from the user record
            $this->profile_picture = null;
            $this->save();
            
            return true;
        }
        
        return false;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'service_user');
    }

    public function getAccessibleServices()
    {
        if ($this->isRH()) {
            return Service::pluck('nomService');
        }

        // Récupérer les départements affectés à cet utilisateur
        $assignedDepartments = $this->assignedDepartments();
        
        if ($assignedDepartments->isNotEmpty()) {
            return $assignedDepartments->push($this->service)->filter()->unique()->values();
        }

        if ($this->isAchat()) {
            return collect([
                'Achat', // Make sure this matches exactly what's in your database
                'commandes', 
                'finances'
            ]);
        }

        if ($this->isResponsable()) {
            return collect([
                'Achat', // Make sure this matches exactly what's in your database
                'commandes', 
                'finances',
                'administration_RH'
            ]);
        }

        // Ajoutez d'autres rôles avec leurs départements spécifiques ici
        if ($this->isQuality()) {
            return collect([$this->service, 'controle_qualite']);
        }

        if ($this->isFinance()) {
            return collect([$this->service, 'comptabilite', 'budget']);
        }

        if ($this->isCommande()) {
            return collect([$this->service, 'achat', 'logistique']);
        }

        if ($this->isComptabilite()) {
            return collect([$this->service, 'finance', 'budget']);
        }

        if ($this->isLogistique()) {
            return collect([$this->service, 'achat', 'commandes']);
        }

        if ($this->isSystemInformatique()) {
            return Service::pluck('nomService');
        }

        // Par défaut : seulement leur propre département
        return collect([$this->service]);
    }

    public function canSeeAllFiles()
    {
        // Roles qui peuvent voir TOUS les fichiers d'un département
        return $this->isRH() || 
               $this->isResponsable() || 
               $this->isAchat() || 
               $this->isFinance() ||
               $this->isSystemInformatique();
    }
}
