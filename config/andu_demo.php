<?php

// Jeu de données fictif pour la démonstration, pas un référentiel officiel.
return [
    'name' => 'ANDU JIGEEN KIIRAY',
    'slogan' => 'Union, solidarité et engagement des femmes.',
    'modules' => [
        'regions' => ['title'=>'Régions','singular'=>'Région','icon'=>'geo-alt','fields'=>[
            'name'=>['label'=>'Nom de la région','required'=>true], 'code'=>['label'=>'Code de démonstration','required'=>true]]],
        'departements' => ['title'=>'Départements','singular'=>'Département','icon'=>'buildings','fields'=>[
            'name'=>['label'=>'Nom du département','required'=>true], 'region_id'=>['label'=>'Région','ref'=>'regions','required'=>true]]],
        'arrondissements' => ['title'=>'Arrondissements','singular'=>'Arrondissement','icon'=>'diagram-3','fields'=>[
            'name'=>['label'=>'Nom de l’arrondissement','required'=>true], 'departement_id'=>['label'=>'Département','ref'=>'departements','required'=>true]]],
        'communes' => ['title'=>'Communes','singular'=>'Commune','icon'=>'houses','fields'=>[
            'name'=>['label'=>'Nom de la commune','required'=>true], 'arrondissement_id'=>['label'=>'Arrondissement','ref'=>'arrondissements','required'=>true]]],
        'quartiers' => ['title'=>'Quartiers et villages','singular'=>'Quartier / village','icon'=>'house-door','fields'=>[
            'name'=>['label'=>'Nom du quartier ou village','required'=>true], 'commune_id'=>['label'=>'Commune','ref'=>'communes','required'=>true],
            'type'=>['label'=>'Type','options'=>['Quartier','Village'],'required'=>true]]],
        'organisations' => ['title'=>'Organisations féminines','singular'=>'Organisation','icon'=>'people','fields'=>[
            'name'=>['label'=>'Nom de l’organisation','required'=>true], 'commune_id'=>['label'=>'Commune','ref'=>'communes','required'=>true],
            'type'=>['label'=>'Type','options'=>['Association','Groupement','Coopérative','Autre'],'required'=>true],
            'description'=>['label'=>'Description','type'=>'textarea']]],
        'femmes' => ['title'=>'Femmes recensées','singular'=>'Femme recensée','icon'=>'person-heart','fields'=>[
            'prenom'=>['label'=>'Prénom','required'=>true,'group'=>'Identité'], 'name'=>['label'=>'Nom','required'=>true,'group'=>'Identité'],
            'date_naissance'=>['label'=>'Date de naissance','type'=>'date','group'=>'Identité'],
            'region_id'=>['label'=>'Région','ref'=>'regions','required'=>true,'group'=>'Localisation'],
            'departement_id'=>['label'=>'Département','ref'=>'departements','required'=>true,'group'=>'Localisation','parent'=>'region_id'],
            'arrondissement_id'=>['label'=>'Arrondissement','ref'=>'arrondissements','required'=>true,'group'=>'Localisation','parent'=>'departement_id'],
            'commune_id'=>['label'=>'Commune','ref'=>'communes','required'=>true,'group'=>'Localisation','parent'=>'arrondissement_id'],
            'quartier_id'=>['label'=>'Quartier / village','ref'=>'quartiers','required'=>true,'group'=>'Localisation','parent'=>'commune_id'],
            'telephone'=>['label'=>'Téléphone fictif','type'=>'tel','group'=>'Profil et suivi'],
            'profession'=>['label'=>'Activité professionnelle','group'=>'Profil et suivi'],
            'organisation_id'=>['label'=>'Organisation féminine','ref'=>'organisations','group'=>'Profil et suivi','parent'=>'commune_id'],
            'statut'=>['label'=>'Statut de la fiche','options'=>['Validée','En attente','À vérifier'],'required'=>true,'group'=>'Profil et suivi']]],
        'roles' => ['title'=>'Rôles et permissions','singular'=>'Rôle','icon'=>'shield-lock','fields'=>[
            'name'=>['label'=>'Nom du rôle','required'=>true], 'description'=>['label'=>'Permissions envisagées (indicatives)','type'=>'textarea']]],
        'utilisateurs' => ['title'=>'Utilisateurs','singular'=>'Utilisateur','icon'=>'person-gear','fields'=>[
            'name'=>['label'=>'Nom complet','required'=>true], 'email'=>['label'=>'Adresse e-mail fictive','type'=>'email','required'=>true],
            'role_id'=>['label'=>'Rôle indicatif','ref'=>'roles','required'=>true], 'region_id'=>['label'=>'Région (facultative)','ref'=>'regions'],
            'statut'=>['label'=>'Statut','options'=>['Actif','Inactif'],'required'=>true]]],
    ],
];
