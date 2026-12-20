<?php

return [
    'tutorial_steps' => [
        [
            'num' => '01',
            'title' => 'Record Daily Income',
            'desc' => 'Open the Income menu and click Record Income. Enter your total earnings and completed orders for that day. If you add more earnings on the same date, the system automatically accumulates them without duplicates.',
            'route' => 'incomes.index',
            'cta' => 'Open Income Menu',
        ],
        [
            'num' => '02',
            'title' => 'Track Operational Expenses',
            'desc' => 'Log fuel, meals, mobile data, or app fees through the Expenses menu. When paying with App Balance, your app wallet balance is deducted automatically.',
            'route' => 'expenses.index',
            'cta' => 'Open Expenses Menu',
        ],
        [
            'num' => '03',
            'title' => 'Manage App Balance',
            'desc' => 'Use Add Balance when topping up and Record Usage for balance deductions. Use the More Transactions menu for Balance Refunds or Balance Adjustments.',
            'route' => 'maxim-wallet.index',
            'cta' => 'Open App Balance',
        ],
        [
            'num' => '04',
            'title' => 'Configure Money Allocation',
            'desc' => 'Set aside monthly income percentages for Fuel, Savings, Emergency Fund, and Personal Needs. Allocations keep your cash flow healthy without mixing operating money and savings.',
            'route' => 'allocations.index',
            'cta' => 'Configure Allocations',
        ],
        [
            'num' => '05',
            'title' => 'Monitor Reports & Export CSV',
            'desc' => 'Open the Reports menu to view daily, weekly, or monthly performance complete with trend charts and CSV / Excel export.',
            'route' => 'reports.index',
            'cta' => 'View Reports',
        ],
    ],

    'help_cards' => [
        [
            'title' => 'App Balance Discrepancy',
            'desc' => 'If your DriverCash balance differs from your driver app balance, go to App Balance → More Transactions → Balance Adjustment to sync it immediately.',
            'color' => 'emerald',
        ],
        [
            'title' => 'Install as App (PWA)',
            'desc' => 'You can install DriverCash on your Android home screen or Windows desktop without an app store using the Install DriverCash button in the sidebar or Chrome menu.',
            'color' => 'blue',
        ],
        [
            'title' => 'Account Security & Password',
            'desc' => 'Update your name, email, or password anytime via Settings → Profile & Account Security.',
            'color' => 'amber',
        ],
        [
            'title' => 'Reset Records from Scratch',
            'desc' => 'Want to start a fresh bookkeeping period from zero? Use Clear Transaction History in Settings without deleting your categories or account.',
            'color' => 'rose',
        ],
    ],
    'help_more_title' => 'Still need further assistance?',
    'help_more_desc' => 'Browse frequently asked questions or follow our step-by-step usage guide.',
    'help_open_faq' => 'Open FAQ',
    'help_view_tutorial' => 'View Tutorial',

    'faq_items' => [
        [
            'q' => 'Is DriverCash only for a single ride-hailing platform?',
            'a' => 'No. DriverCash is built universally for all online drivers — including Maxim, Gojek, Grab, ShopeeFood, Lalamove, Uber, and other delivery or mobility platforms.',
        ],
        [
            'q' => 'Is topping up App Balance counted as an operational expense?',
            'a' => 'No. Adding balance is a transfer into your app wallet and remains your asset. Operational expenses are only counted when balance or cash is actually spent on fuel, meals, or service fees.',
        ],
        [
            'q' => 'What happens when I record an expense paid via App Balance?',
            'a' => 'DriverCash automatically deducts your app wallet balance and links the transaction so it is never double-counted.',
        ],
        [
            'q' => 'Are Light Mode, Dark Mode, and Language preferences saved automatically?',
            'a' => 'Yes. Theme preferences are saved locally in localStorage, while your language choice is saved to your user account and browser cookie so it stays active across reloads and logins.',
        ],
        [
            'q' => 'How do I download my financial reports?',
            'a' => 'Open the Reports menu, choose your desired date range, and click Export CSV / Excel at the top right to download your report.',
        ],
    ],

    'terms_sections' => [
        [
            'title' => '1. Scope of Service',
            'body' => 'DriverCash is a personal financial tracking and management application designed to help online ride-hailing and delivery drivers independently manage income, expenses, app balances, and fund allocations.',
        ],
        [
            'title' => '2. User Data Responsibility',
            'body' => 'All income, expense, and app balance figures are entered manually by the user. Users are responsible for safeguarding their account password and the accuracy of recorded amounts.',
        ],
        [
            'title' => '3. Availability & Updates',
            'body' => 'We strive to keep the application secure, fast, and compatible across mobile and desktop devices. Features and interfaces may be updated periodically to improve user experience.',
        ],
        [
            'title' => '4. Platform Independence',
            'body' => 'DriverCash is an independent financial tool and is not directly affiliated with any specific ride-hailing or delivery provider (Maxim, Gojek, Grab, ShopeeFood, etc.).',
        ],
    ],

    'privacy_sections' => [
        [
            'title' => '1. Data We Store',
            'body' => 'DriverCash only stores basic account details (name and email) and financial records you intentionally enter, such as daily income, operational expenses, app balance transactions, and allocation targets.',
        ],
        [
            'title' => '2. Data Isolation & Security',
            'body' => 'Your password is hashed using standard Laravel encryption. All financial queries are strictly isolated per user account so no other user can access your financial data.',
        ],
        [
            'title' => '3. PWA Offline Cache & Local Storage',
            'body' => 'The DriverCash PWA Service Worker only caches static assets (CSS, JS, icons, and the offline fallback page). Private financial data and login pages are never stored in public offline caches.',
        ],
        [
            'title' => '4. Full User Control',
            'body' => 'You have full control to edit records, export reports to CSV, clear transaction history, or delete your account anytime from the Settings menu.',
        ],
    ],

    'about_description' => 'Smart Financial Management for Online Drivers — helping Maxim, Gojek, Grab, ShopeeFood, and other online drivers track net profit, operational expenses, app balances, and savings allocations accurately in real time.',
    'about_version_label' => 'App Version',
    'about_version_value' => 'v2.0 SaaS PWA',
    'about_lang_label' => 'Language Support',
    'about_lang_value' => '6 Global Languages',
    'about_theme_label' => 'Theme Support',
    'about_theme_value' => 'Light & Dark Mode',

    'rating_question' => 'How is your experience using DriverCash?',
    'rating_subtitle' => 'Select a star rating from 1 to 5',
    'rating_selected' => 'Your selection:',
    'rating_stars_unit' => 'Stars',
    'rating_feedback_label' => 'Suggestions or Feedback (Optional)',
    'rating_feedback_placeholder' => 'Share what you like or suggest improvements for DriverCash...',
    'rating_submit' => 'Submit Rating',
    'rating_success' => 'Thank you! Your :stars-star rating means a lot to the development of DriverCash.',
];

