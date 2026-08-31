<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Compte administrateur par défaut
        User::create([
            'name' => 'Administrateur Kufuli',
            'email' => 'contact@pialoa-tech.com',
            'password' => Hash::make('kufuli-pialoatch2026'),
            'role' => 'admin',
            'statut' => 'actif',
        ]);
    User::create([
            'name' => 'client test',
            'email' => 'sibefeunzeyocl@gmail.com',
            'password' => Hash::make('luc-password'),
            'role' => 'client',
            'statut' => 'actif',
        ]);
        //Quelques produits de démonstration (issus du catalogue kufulis.com)
        Product::create([
            'nom' => 'All in One',
            'description' => "Serrure connectée complète, s'adapte à tous types de portes.",
            'type' => 'All in one',
            'fonctionnalites' => 'Déverrouillage Bluetooth, par code, carte magnétique et clé physique',
            'prix_unitaire' => 75000,
            'prix_installation' => 10000,
            'actif' => true,
        ]);

        Product::create([
            'nom' => '2 in One (Bluetooth + Carte)',
            'description' => 'Serrure connectée avec double mode de déverrouillage.',
            'type' => '2 in one',
            'fonctionnalites' => 'Déverrouillage Bluetooth et par carte magnétique',
            'prix_unitaire' => 55000,
            'prix_installation' => 8000,
            'actif' => true,
        ]);

        Product::create([
            'nom' => '2 in One (Bluetooth + Code)',
            'description' => 'Serrure connectée avec déverrouillage par Bluetooth ou code.',
            'type' => '2 in one',
            'fonctionnalites' => 'Déverrouillage Bluetooth et par code',
            'prix_unitaire' => 55000,
            'prix_installation' => 8000,
            'actif' => true,
        ]);
    }
}
