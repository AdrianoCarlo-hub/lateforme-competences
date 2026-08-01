<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class RegisterRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['name'=>'required|string|max:255','prenom'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:8|confirmed','photo_profil'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048','biographie'=>'nullable|string|max:2000','ville'=>'required|string|max:120']; }
    public function messages(): array { return ['name.required'=>'Le nom est obligatoire.','prenom.required'=>'Le prénom est obligatoire.','email.required'=>"L’adresse e-mail est obligatoire.",'email.unique'=>'Cette adresse e-mail est déjà utilisée.','password.confirmed'=>'La confirmation du mot de passe ne correspond pas.','photo_profil.image'=>'La photo doit être une image.','photo_profil.max'=>'La photo ne doit pas dépasser 2 Mo.','ville.required'=>'La ville est obligatoire.']; }
}
