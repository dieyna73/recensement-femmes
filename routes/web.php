<?php

/*
|--------------------------------------------------------------------------
| Importation des contrôleurs et des middlewares
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Facades\Route;

use App\Http\Middleware\EnsureActiveAccount;
use Spatie\Permission\Middleware\RoleMiddleware;

// Authentification
use App\Http\Controllers\Auth\LoginController;

// Tableau de bord
use App\Http\Controllers\DashboardController;

// Administration
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\AffectationController;

// Gestion territoriale
use App\Http\Controllers\RegionController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\ArrondissementController;
use App\Http\Controllers\CommuneController;
use App\Http\Controllers\QuartierController;

// Recensement des femmes
use App\Http\Controllers\FemmeController;


/*
|--------------------------------------------------------------------------
| 1. Page d'accueil
|--------------------------------------------------------------------------
|
| Redirection vers le tableau de bord de la plateforme.
|
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});


/*
|--------------------------------------------------------------------------
| 2. Authentification
|--------------------------------------------------------------------------
|
| Routes accessibles uniquement aux visiteurs non connectés.
|
*/

Route::middleware('guest')->group(function () {

    // Affichage du formulaire de connexion

    Route::get('/login', [
        LoginController::class,
        'showLoginForm'
    ])->name('login');


    // Traitement de la connexion
    // Maximum de 5 tentatives par minute

    Route::post('/login', [
        LoginController::class,
        'login'
    ])->middleware('throttle:5,1')
      ->name('login.submit');

});


/*
|--------------------------------------------------------------------------
| 3. Déconnexion
|--------------------------------------------------------------------------
|
| Accessible à tout utilisateur authentifié,
| même lorsque son compte vient d'être désactivé.
|
*/

Route::post('/logout', [
    LoginController::class,
    'logout'
])->middleware('auth')
  ->name('logout');


/*
|--------------------------------------------------------------------------
| 4. Espace sécurisé
|--------------------------------------------------------------------------
|
| Toutes les routes de ce groupe nécessitent :
|
| - Un utilisateur authentifié ;
| - Un compte utilisateur actif.
|
*/

Route::middleware([
    'auth',
    EnsureActiveAccount::class,
])->group(function () {


    /*
    |--------------------------------------------------------------------------
    | 4.1. Tableau de bord et espace personnel
    |--------------------------------------------------------------------------
    |
    | Permission requise : dashboard.consulter
    |
    */

    Route::middleware('can:dashboard.consulter')
        ->group(function () {

        // Tableau de bord principal

        Route::get('/dashboard', [
            DashboardController::class,
            'index'
        ])->name('dashboard');


        // Espace personnel de l'utilisateur

        Route::view('/espace', 'auth.espace')
            ->name('espace');

    });


    /*
    |--------------------------------------------------------------------------
    | 4.2. Gestion des territoires
    |--------------------------------------------------------------------------
    |
    | Permission requise : territoires.gerer
    |
    | Gestion des différentes subdivisions territoriales du Sénégal.
    |
    */

    Route::middleware('can:territoires.gerer')
        ->group(function () {

        // Gestion des régions

        Route::resource('regions', RegionController::class)
            ->parameters([
                'regions' => 'region'
            ]);


        // Gestion des départements

        Route::resource(
            'departements',
            DepartementController::class
        )->parameters([
            'departements' => 'departement'
        ]);


        // Gestion des arrondissements

        Route::resource(
            'arrondissements',
            ArrondissementController::class
        )->parameters([
            'arrondissements' => 'arrondissement'
        ]);


        // Gestion des communes

        Route::resource('communes', CommuneController::class)
            ->parameters([
                'communes' => 'commune'
            ]);


        // Gestion des quartiers et villages

        Route::resource('quartiers', QuartierController::class)
            ->parameters([
                'quartiers' => 'quartier'
            ]);

    });


    /*
    |--------------------------------------------------------------------------
    | 4.3. Recensement des femmes
    |--------------------------------------------------------------------------
    |
    | Les autorisations sont contrôlées par FemmePolicy.
    |
    | Chaque agent recenseur accède uniquement
    | aux localités qui lui sont affectées.
    |
    */

    // Chargement dynamique des listes géographiques
    // Région, département, commune, quartier ou village

    Route::get('/femmes/geographie', [
        FemmeController::class,
        'geographie'
    ])->name('femmes.geographie');


    // Validation ou retour d'une fiche pour vérification

    Route::patch('/femmes/{femme}/statut', [
        FemmeController::class,
        'changerStatut'
    ])->name('femmes.statut');


    // Gestion des fiches individuelles
    // Liste, création, consultation et modification
    // La suppression est volontairement désactivée

    Route::resource('femmes', FemmeController::class)
        ->parameters([
            'femmes' => 'femme'
        ])
        ->except(['destroy']);


    /*
    |--------------------------------------------------------------------------
    | 4.4. Administration des utilisateurs
    |--------------------------------------------------------------------------
    |
    | Accès réservé au super-administrateur.
    |
    | Permission requise : utilisateurs.gerer
    |
    */

    Route::middleware([
        RoleMiddleware::class . ':super-administrateur',
        'can:utilisateurs.gerer',
    ])->group(function () {


        /*
        |--------------------------------------------------------------------------
        | Gestion des comptes utilisateurs
        |--------------------------------------------------------------------------
        */

        // Liste, création, consultation et modification
        // La suppression des utilisateurs est désactivée

        Route::resource(
            'utilisateurs',
            UtilisateurController::class
        )->parameters([
            'utilisateurs' => 'utilisateur'
        ])->except(['destroy']);


        // Activation ou désactivation d'un compte

        Route::patch('/utilisateurs/{utilisateur}/statut', [
            UtilisateurController::class,
            'changerStatut'
        ])->name('utilisateurs.statut');


        /*
        |--------------------------------------------------------------------------
        | Affectation territoriale des agents recenseurs
        |--------------------------------------------------------------------------
        |
        | Attribution des quartiers et villages aux agents.
        |
        */

        Route::prefix('utilisateurs/{utilisateur}/affectations')
            ->name('affectations.')
            ->group(function () {

            // Consulter les affectations d'un agent

            Route::get('/', [
                AffectationController::class,
                'index'
            ])->name('index');


            // Affecter une localité à un agent

            Route::post('/', [
                AffectationController::class,
                'store'
            ])->name('store');


            // Retirer une affectation territoriale

            Route::delete('/{quartier}', [
                AffectationController::class,
                'destroy'
            ])->name('destroy');

        });

    });


    /*
    |--------------------------------------------------------------------------
    | 4.5. Gestion des organisations féminines
    |--------------------------------------------------------------------------
    |
    | Module à implémenter :
    |
    | - Associations féminines
    | - Groupements de femmes
    | - GIE
    | - Coopératives
    |
    | Permission prévue : organisations.gerer
    |
    */


    /*
    |--------------------------------------------------------------------------
    | 4.6. Gestion des rôles et permissions
    |--------------------------------------------------------------------------
    |
    | Module à implémenter.
    |
    | Permission prévue : roles.gerer
    |
    */


    /*
    |--------------------------------------------------------------------------
    | 4.7. Rapports et statistiques
    |--------------------------------------------------------------------------
    |
    | Module à implémenter :
    |
    | - Statistiques nationales
    | - Statistiques par région
    | - Statistiques par département
    | - Statistiques par commune
    | - Exportation Excel et PDF
    |
    | Permissions prévues :
    | rapports.consulter
    | rapports.exporter
    |
    */


    /*
    |--------------------------------------------------------------------------
    | 4.8. Journal d'audit
    |--------------------------------------------------------------------------
    |
    | Module à implémenter :
    |
    | - Historique des connexions
    | - Historique des recensements
    | - Historique des modifications
    | - Historique des validations
    |
    */

});


/*
|--------------------------------------------------------------------------
| 5. Template de démonstration
|--------------------------------------------------------------------------
|
| Chargement uniquement dans l'environnement local.
| Les interfaces de démonstration ne doivent pas utiliser
| les données personnelles réelles du recensement.
|
*/

if (app()->environment('local')) {

    require __DIR__.'/andu_demo.php';

}