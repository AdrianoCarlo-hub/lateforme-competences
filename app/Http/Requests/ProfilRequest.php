<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class ProfilRequest extends FormRequest { public function authorize(): bool{return true;} public function rules():array{return ['name'=>'required|string|max:255','prenom'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email,'.$this->user()->id,'ville'=>'required|string|max:120','biographie'=>'nullable|string|max:2000','photo_profil'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'];} public function messages():array{return ['name.required'=>'Le nom est obligatoire.','prenom.required'=>'Le prénom est obligatoire.','email.unique'=>'Cette adresse e-mail est déjà utilisée.','ville.required'=>'La ville est obligatoire.','photo_profil.image'=>'La photo doit être une image.'];} }
