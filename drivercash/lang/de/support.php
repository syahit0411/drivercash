<?php

return [
    'tutorial_steps' => [
        [
            'num' => '01',
            'title' => 'Tägliche Einnahmen erfassen',
            'desc' => 'Öffnen Sie Einnahmen und klicken Sie auf Einnahme erfassen. Geben Sie Gesamteinnahmen und Fahrten ein. Weitere Einträge am selben Tag werden automatisch summiert.',
            'route' => 'incomes.index',
            'cta' => 'Einnahmen öffnen',
        ],
        [
            'num' => '02',
            'title' => 'Betriebsausgaben verfolgen',
            'desc' => 'Erfassen Sie Kraftstoff, Verpflegung, Datenvolumen oder Gebühren unter Ausgaben. Bei Zahlung über App-Guthaben wird Ihr Wallet automatisch belastet.',
            'route' => 'expenses.index',
            'cta' => 'Ausgaben öffnen',
        ],
        [
            'num' => '03',
            'title' => 'App-Guthaben verwalten',
            'desc' => 'Nutzen Sie Guthaben aufladen für Einzahlungen und Nutzung erfassen für Abzüge. Unter Weitere Transaktionen finden Sie Rückerstattungen und Korrekturen.',
            'route' => 'maxim-wallet.index',
            'cta' => 'App-Guthaben öffnen',
        ],
        [
            'num' => '04',
            'title' => 'Geldverteilung einrichten',
            'desc' => 'Legen Sie monatliche Prozentsätze für Kraftstoff, Ersparnisse, Notfallfonds und persönliche Ausgaben fest.',
            'route' => 'allocations.index',
            'cta' => 'Verteilung einrichten',
        ],
        [
            'num' => '05',
            'title' => 'Berichte & CSV-Export nutzen',
            'desc' => 'Öffnen Sie Berichte für tägliche, wöchentliche oder monatliche Auswertungen inklusive Diagrammen und CSV / Excel-Export.',
            'route' => 'reports.index',
            'cta' => 'Berichte ansehen',
        ],
    ],

    'help_cards' => [
        [
            'title' => 'Abweichung beim App-Guthaben',
            'desc' => 'Falls Ihr DriverCash-Guthaben von Ihrer Fahrer-App abweicht, nutzen Sie App-Guthaben → Weitere Transaktionen → Guthabenkorrektur.',
            'color' => 'emerald',
        ],
        [
            'title' => 'Als App installieren (PWA)',
            'desc' => 'Installieren Sie DriverCash auf Android oder Windows über die Schaltfläche DriverCash installieren in der Seitenleiste.',
            'color' => 'blue',
        ],
        [
            'title' => 'Kontosicherheit & Passwort',
            'desc' => 'Aktualisieren Sie Name, E-Mail oder Passwort jederzeit unter Einstellungen → Profil & Kontosicherheit.',
            'color' => 'amber',
        ],
        [
            'title' => 'Aufzeichnungen zurücksetzen',
            'desc' => 'Möchten Sie bei Null beginnen? Nutzen Sie Transaktionsverlauf löschen in den Einstellungen, ohne Kategorien zu verlieren.',
            'color' => 'rose',
        ],
    ],
    'help_more_title' => 'Benötigen Sie weitere Hilfe?',
    'help_more_desc' => 'Lesen Sie unsere häufig gestellten Fragen oder die Schritt-für-Schritt-Anleitung.',
    'help_open_faq' => 'FAQ öffnen',
    'help_view_tutorial' => 'Anleitung ansehen',

    'faq_items' => [
        [
            'q' => 'Ist DriverCash nur für eine einzige Fahrdienst-Plattform gedacht?',
            'a' => 'Nein. DriverCash ist universell für alle Online-Fahrer und Kuriere geeignet (Maxim, Uber, Bolt, Lieferando, Gojek, Grab usw.).',
        ],
        [
            'q' => 'Zählt das Aufladen des App-Guthabens als Betriebsausgabe?',
            'a' => 'Nein. Eine Aufladung ist eine Umbuchung in Ihr App-Wallet und bleibt Ihr Guthaben. Ausgaben zählen erst bei tatsächlichem Verbrauch.',
        ],
        [
            'q' => 'Was passiert bei einer Ausgabe mit Zahlungsmethode App-Guthaben?',
            'a' => 'DriverCash zieht den Betrag automatisch vom App-Wallet ab und verknüpft beide Einträge gegen Doppelzählung.',
        ],
        [
            'q' => 'Werden Hellmodus, Dunkelmodus und Sprache gespeichert?',
            'a' => 'Ja. Das Design wird lokal im Browser gespeichert und Ihre Sprache in Ihrem Benutzerkonto sowie per Cookie gesichert.',
        ],
        [
            'q' => 'Wie lade ich meine Finanzberichte herunter?',
            'a' => 'Öffnen Sie Berichte, wählen Sie den Zeitraum und klicken Sie oben rechts auf CSV / Excel exportieren.',
        ],
    ],

    'terms_sections' => [
        [
            'title' => '1. Leistungsumfang',
            'body' => 'DriverCash ist eine persönliche Finanzanwendung für Online-Fahrer zur selbstständigen Verwaltung von Einnahmen, Ausgaben, App-Guthaben und Rücklagen.',
        ],
        [
            'title' => '2. Verantwortung für Daten',
            'body' => 'Alle Beträge werden manuell eingegeben. Der Nutzer ist für den Schutz seines Passworts und die Richtigkeit der Angaben verantwortlich.',
        ],
        [
            'title' => '3. Verfügbarkeit & Updates',
            'body' => 'Wir bemühen uns, die App sicher, schnell und auf Mobilgeräten sowie Desktops kompatibel zu halten.',
        ],
        [
            'title' => '4. Plattform-Unabhängigkeit',
            'body' => 'DriverCash ist ein unabhängiges Tool und steht in keiner direkten Verbindung zu bestimmten Fahrdienst- oder Lieferanbietern.',
        ],
    ],

    'privacy_sections' => [
        [
            'title' => '1. Gespeicherte Daten',
            'body' => 'DriverCash speichert nur grundlegende Kontodaten (Name, E-Mail) sowie die von Ihnen erfassten Finanzbuchungen.',
        ],
        [
            'title' => '2. Datentrennung & Sicherheit',
            'body' => 'Ihr Passwort wird nach Laravel-Standard verschlüsselt und alle Datenbankabfragen sind strikt pro Benutzerkonto isoliert.',
        ],
        [
            'title' => '3. PWA Offline-Cache',
            'body' => 'Der Service Worker speichert nur statische Dateien (CSS, JS, Icons). Private Finanzdaten werden niemals öffentlich zwischengespeichert.',
        ],
        [
            'title' => '4. Volle Benutzerkontrolle',
            'body' => 'Sie können jederzeit Einträge bearbeiten, CSV-Berichte exportieren, den Verlauf löschen oder Ihr Konto entfernen.',
        ],
    ],

    'about_description' => 'Intelligentes Finanzmanagement für Online-Fahrer — hilft Fahrern aller Plattformen, Reingewinn, Betriebskosten, App-Guthaben und Sparziele in Echtzeit zu verfolgen.',
    'about_version_label' => 'App-Version',
    'about_version_value' => 'v2.0 SaaS PWA',
    'about_lang_label' => 'Sprachunterstützung',
    'about_lang_value' => '6 Weltsprachen',
    'about_theme_label' => 'Design-Unterstützung',
    'about_theme_value' => 'Hell- & Dunkelmodus',

    'rating_question' => 'Wie zufrieden sind Sie mit DriverCash?',
    'rating_subtitle' => 'Wählen Sie eine Bewertung von 1 bis 5 Sternen',
    'rating_selected' => 'Ihre Auswahl:',
    'rating_stars_unit' => 'Sterne',
    'rating_feedback_label' => 'Vorschläge oder Feedback (Optional)',
    'rating_feedback_placeholder' => 'Schreiben Sie, was Ihnen gefällt oder wie wir DriverCash verbessern können...',
    'rating_submit' => 'Bewertung senden',
    'rating_success' => 'Vielen Dank! Ihre :stars-Sterne-Bewertung hilft uns bei der Weiterentwicklung von DriverCash.',
];

