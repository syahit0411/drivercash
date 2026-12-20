<?php

return [
    'tutorial_steps' => [
        [
            'num' => '01',
            'title' => 'Registrar Ingresos Diarios',
            'desc' => 'Abra el menú Ingresos y pulse Registrar Ingreso. Ingrese sus ganancias totales y pedidos completados del día. Si añade más ingresos en la misma fecha, el sistema los acumula sin duplicados.',
            'route' => 'incomes.index',
            'cta' => 'Ir a Ingresos',
        ],
        [
            'num' => '02',
            'title' => 'Registrar Gastos Operativos',
            'desc' => 'Registre combustible, comidas, datos móviles o comisiones en el menú Gastos. Al pagar con Saldo de App, su saldo se descuenta automáticamente.',
            'route' => 'expenses.index',
            'cta' => 'Ir a Gastos',
        ],
        [
            'num' => '03',
            'title' => 'Gestionar Saldo de App',
            'desc' => 'Use Recargar Saldo al añadir fondos y Registrar Uso para deducciones. Use Más Transacciones para Reembolsos o Ajustes de Saldo.',
            'route' => 'maxim-wallet.index',
            'cta' => 'Ir a Saldo de App',
        ],
        [
            'num' => '04',
            'title' => 'Configurar Asignación de Fondos',
            'desc' => 'Aparte porcentajes de sus ingresos mensuales para Combustible, Ahorros, Fondo de Emergencia y Gastos Personales para mantener un flujo de caja saludable.',
            'route' => 'allocations.index',
            'cta' => 'Configurar Asignaciones',
        ],
        [
            'num' => '05',
            'title' => 'Monitorear Informes y Exportar CSV',
            'desc' => 'Abra Informes para ver el rendimiento diario, semanal o mensual completo con gráficos y exportación a CSV / Excel.',
            'route' => 'reports.index',
            'cta' => 'Ver Informes',
        ],
    ],

    'help_cards' => [
        [
            'title' => 'Diferencia en el Saldo de App',
            'desc' => 'Si su saldo en DriverCash difiere de su aplicación de conductor, vaya a Saldo de App → Más Transacciones → Ajuste de Saldo para sincronizarlo al instante.',
            'color' => 'emerald',
        ],
        [
            'title' => 'Instalar como App (PWA)',
            'desc' => 'Puede instalar DriverCash en la pantalla de inicio de Android o escritorio Windows mediante el botón Instalar DriverCash en la barra lateral.',
            'color' => 'blue',
        ],
        [
            'title' => 'Seguridad de Cuenta y Contraseña',
            'desc' => 'Actualice su nombre, correo o contraseña en cualquier momento desde Configuración → Perfil y Seguridad.',
            'color' => 'amber',
        ],
        [
            'title' => 'Reiniciar Registros desde Cero',
            'desc' => '¿Desea iniciar un nuevo período contable desde cero? Use Limpiar Historial de Transacciones en Configuración sin borrar sus categorías ni cuenta.',
            'color' => 'rose',
        ],
    ],
    'help_more_title' => '¿Aún necesita más ayuda?',
    'help_more_desc' => 'Consulte las preguntas frecuentes o siga nuestra guía paso a paso.',
    'help_open_faq' => 'Abrir Preguntas Frecuentes',
    'help_view_tutorial' => 'Ver Tutorial',

    'faq_items' => [
        [
            'q' => '¿DriverCash es solo para una plataforma de transporte?',
            'a' => 'No. DriverCash está diseñado universalmente para todos los conductores en línea: Maxim, Gojek, Grab, ShopeeFood, Uber, DiDi y otras plataformas de entrega.',
        ],
        [
            'q' => '¿Recargar el Saldo de App cuenta como gasto operativo?',
            'a' => 'No. Recargar saldo es una transferencia a su billetera y sigue siendo su activo. Los gastos solo se contabilizan cuando el saldo o efectivo se utiliza realmente.',
        ],
        [
            'q' => '¿Qué sucede al registrar un gasto pagado con Saldo de App?',
            'a' => 'DriverCash descuenta automáticamente su saldo de billetera y vincula la transacción para evitar conteos dobles.',
        ],
        [
            'q' => '¿El Modo Claro, Modo Oscuro e Idioma se guardan automáticamente?',
            'a' => 'Sí. El tema se guarda en localStorage y su idioma se guarda en su cuenta de usuario y cookie del navegador.',
        ],
        [
            'q' => '¿Cómo descargo mis informes financieros?',
            'a' => 'Abra el menú Informes, seleccione el rango de fechas y haga clic en Exportar CSV / Excel en la parte superior derecha.',
        ],
    ],

    'terms_sections' => [
        [
            'title' => '1. Alcance del Servicio',
            'body' => 'DriverCash es una aplicación de gestión financiera personal diseñada para ayudar a conductores en línea a administrar ingresos, gastos, saldos de app y asignaciones de forma independiente.',
        ],
        [
            'title' => '2. Responsabilidad de Datos',
            'body' => 'Todas las cifras son ingresadas manualmente por el usuario, quien es responsable de proteger su contraseña y la exactitud de los montos registrados.',
        ],
        [
            'title' => '3. Disponibilidad y Actualizaciones',
            'body' => 'Nos esforzamos por mantener la aplicación segura, rápida y compatible en dispositivos móviles y de escritorio.',
        ],
        [
            'title' => '4. Independencia de Plataforma',
            'body' => 'DriverCash es una herramienta independiente y no está afiliada directamente con ningún proveedor específico de transporte o entrega.',
        ],
    ],

    'privacy_sections' => [
        [
            'title' => '1. Datos que Almacenamos',
            'body' => 'DriverCash solo almacena datos básicos de cuenta (nombre y correo) y los registros financieros que usted ingresa voluntariamente.',
        ],
        [
            'title' => '2. Aislamiento y Seguridad',
            'body' => 'Su contraseña se cifra mediante el estándar de Laravel y todas las consultas financieras están estrictamente aisladas por usuario.',
        ],
        [
            'title' => '3. Caché Offline PWA',
            'body' => 'El Service Worker de DriverCash solo almacena activos estáticos. Los datos financieros privados y el inicio de sesión nunca se almacenan en caché pública.',
        ],
        [
            'title' => '4. Control Total del Usuario',
            'body' => 'Tiene control total para editar registros, exportar informes a CSV, limpiar el historial o eliminar su cuenta desde Configuración.',
        ],
    ],

    'about_description' => 'Gestión Financiera Inteligente para Conductores en Línea: ayuda a conductores de todo tipo de plataformas a controlar beneficios netos, gastos operativos, saldos y ahorros en tiempo real.',
    'about_version_label' => 'Versión de App',
    'about_version_value' => 'v2.0 SaaS PWA',
    'about_lang_label' => 'Idiomas Soportados',
    'about_lang_value' => '6 Idiomas Globales',
    'about_theme_label' => 'Soporte de Tema',
    'about_theme_value' => 'Modo Claro y Oscuro',

    'rating_question' => '¿Cómo ha sido su experiencia usando DriverCash?',
    'rating_subtitle' => 'Seleccione una calificación de 1 a 5 estrellas',
    'rating_selected' => 'Su selección:',
    'rating_stars_unit' => 'Estrellas',
    'rating_feedback_label' => 'Sugerencias o Comentarios (Opcional)',
    'rating_feedback_placeholder' => 'Escriba lo que más le gusta o sugerencias para mejorar DriverCash...',
    'rating_submit' => 'Enviar Calificación',
    'rating_success' => '¡Gracias! Su calificación de :stars estrellas es muy valiosa para el desarrollo de DriverCash.',
];

