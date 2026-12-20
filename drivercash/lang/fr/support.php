<?php

return [
    'tutorial_steps' => [
        [
            'num' => '01',
            'title' => 'Enregistrer les Revenus Quotidiens',
            'desc' => 'Ouvrez le menu Revenus et cliquez sur Enregistrer un Revenu. Saisissez vos gains totaux et le nombre de courses. Les ajouts le même jour sont cumulés automatiquement sans doublon.',
            'route' => 'incomes.index',
            'cta' => 'Ouvrir Revenus',
        ],
        [
            'num' => '02',
            'title' => 'Suivre les Dépenses Opérationnelles',
            'desc' => 'Enregistrez carburant, repas, forfait mobile ou frais via le menu Dépenses. En payant par Solde Application, votre portefeuille est débité automatiquement.',
            'route' => 'expenses.index',
            'cta' => 'Ouvrir Dépenses',
        ],
        [
            'num' => '03',
            'title' => 'Gérer le Solde Application',
            'desc' => 'Utilisez Ajouter du Solde pour les recharges et Enregistrer l\'Utilisation pour les déductions. Utilisez Autres Transactions pour les Remboursements ou Ajustements.',
            'route' => 'maxim-wallet.index',
            'cta' => 'Ouvrir Solde App',
        ],
        [
            'num' => '04',
            'title' => 'Configurer l\'Allocation de Fonds',
            'desc' => 'Mettez de côté des pourcentages de vos revenus mensuels pour le Carburant, l\'Épargne, le Fonds d\'Urgence et les Besoins Personnels.',
            'route' => 'allocations.index',
            'cta' => 'Configurer Allocations',
        ],
        [
            'num' => '05',
            'title' => 'Consulter les Rapports & Export CSV',
            'desc' => 'Ouvrez Rapports pour analyser vos performances quotidiennes, hebdomadaires ou mensuelles avec graphiques et export CSV / Excel.',
            'route' => 'reports.index',
            'cta' => 'Voir les Rapports',
        ],
    ],

    'help_cards' => [
        [
            'title' => 'Écart de Solde Application',
            'desc' => 'Si votre solde DriverCash diffère de celui de votre application chauffeur, allez dans Solde Application → Autres Transactions → Ajustement de Solde.',
            'color' => 'emerald',
        ],
        [
            'title' => 'Installer en tant qu\'App (PWA)',
            'desc' => 'Installez DriverCash sur votre écran d\'accueil Android ou Windows via le bouton Installer DriverCash dans la barre latérale.',
            'color' => 'blue',
        ],
        [
            'title' => 'Sécurité du Compte & Mot de Passe',
            'desc' => 'Mettez à jour votre nom, e-mail ou mot de passe à tout moment via Paramètres → Profil & Sécurité.',
            'color' => 'amber',
        ],
        [
            'title' => 'Réinitialiser l\'Historique',
            'desc' => 'Vous souhaitez repartir de zéro ? Utilisez Effacer l\'Historique des Transactions dans Paramètres sans supprimer vos catégories.',
            'color' => 'rose',
        ],
    ],
    'help_more_title' => 'Besoin d\'aide supplémentaire ?',
    'help_more_desc' => 'Consultez la FAQ ou suivez notre guide étape par étape.',
    'help_open_faq' => 'Ouvrir la FAQ',
    'help_view_tutorial' => 'Voir le Tutoriel',

    'faq_items' => [
        [
            'q' => 'DriverCash est-il réservé à une seule plateforme VTC/livraison ?',
            'a' => 'Non. DriverCash est conçu pour tous les chauffeurs et livreurs en ligne : Uber, Bolt, Maxim, Gojek, Grab, Deliveroo, etc.',
        ],
        [
            'q' => 'La recharge du Solde Application compte-t-elle comme une dépense ?',
            'a' => 'Non. Une recharge est un transfert vers votre portefeuille et reste votre actif. Les dépenses ne sont comptées que lors d\'une dépense réelle.',
        ],
        [
            'q' => 'Que se passe-t-il lorsque je paie une dépense via Solde Application ?',
            'a' => 'DriverCash déduit automatiquement le montant de votre solde et lie la transaction pour éviter tout double comptage.',
        ],
        [
            'q' => 'Les modes Clair, Sombre et la Langue sont-ils sauvegardés ?',
            'a' => 'Oui. Le thème est enregistré dans localStorage et votre langue est enregistrée sur votre compte utilisateur et cookie.',
        ],
        [
            'q' => 'Comment télécharger mes rapports financiers ?',
            'a' => 'Ouvrez Rapports, choisissez la période souhaitée et cliquez sur Exporter CSV / Excel en haut à droite.',
        ],
    ],

    'terms_sections' => [
        [
            'title' => '1. Portée du Service',
            'body' => 'DriverCash est une application de gestion financière personnelle conçue pour aider les chauffeurs en ligne à suivre revenus, dépenses, soldes et allocations.',
        ],
        [
            'title' => '2. Responsabilité des Données',
            'body' => 'Tous les montants sont saisis manuellement par l\'utilisateur, responsable de la sécurité de son mot de passe et de l\'exactitude des données.',
        ],
        [
            'title' => '3. Disponibilité & Mises à Jour',
            'body' => 'Nous veillons à maintenir l\'application sécurisée, rapide et compatible sur mobile et ordinateur.',
        ],
        [
            'title' => '4. Indépendance de la Plateforme',
            'body' => 'DriverCash est un outil indépendant et n\'est affilié directement à aucun fournisseur spécifique de transport ou de livraison.',
        ],
    ],

    'privacy_sections' => [
        [
            'title' => '1. Données Conservées',
            'body' => 'DriverCash conserve uniquement vos informations de compte de base (nom, e-mail) et les écritures financières que vous saisissez.',
        ],
        [
            'title' => '2. Isolation & Sécurité',
            'body' => 'Votre mot de passe est chiffré selon les normes Laravel et chaque requête est strictement isolée par compte utilisateur.',
        ],
        [
            'title' => '3. Cache Hors Ligne PWA',
            'body' => 'Le Service Worker ne met en cache que les ressources statiques. Vos données financières privées ne sont jamais mises en cache public.',
        ],
        [
            'title' => '4. Contrôle Total',
            'body' => 'Vous pouvez modifier vos saisies, exporter en CSV, vider l\'historique ou supprimer votre compte à tout moment dans Paramètres.',
        ],
    ],

    'about_description' => 'Gestion Financière Intelligente pour Chauffeurs en Ligne — aide les chauffeurs de toutes plateformes à suivre leur bénéfice net, leurs coûts et leurs objectifs en temps réel.',
    'about_version_label' => 'Version de l\'App',
    'about_version_value' => 'v2.0 SaaS PWA',
    'about_lang_label' => 'Langues Supportées',
    'about_lang_value' => '6 Langues Mondiales',
    'about_theme_label' => 'Thèmes Supportés',
    'about_theme_value' => 'Mode Clair & Sombre',

    'rating_question' => 'Quelle est votre expérience avec DriverCash ?',
    'rating_subtitle' => 'Sélectionnez une note de 1 à 5 étoiles',
    'rating_selected' => 'Votre choix :',
    'rating_stars_unit' => 'Étoiles',
    'rating_feedback_label' => 'Suggestions ou Commentaires (Optionnel)',
    'rating_feedback_placeholder' => 'Partagez ce que vous aimez ou proposez des améliorations...',
    'rating_submit' => 'Envoyer la Note',
    'rating_success' => 'Merci ! Votre note de :stars étoiles compte beaucoup pour le développement de DriverCash.',
];

