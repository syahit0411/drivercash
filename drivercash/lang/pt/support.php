<?php

return [
    'tutorial_steps' => [
        [
            'num' => '01',
            'title' => 'Registrar Receitas Diárias',
            'desc' => 'Abra o menu Receitas e clique em Registrar Receita. Informe seus ganhos totais e corridas concluídas no dia. Entradas na mesma data são somadas automaticamente sem duplicidade.',
            'route' => 'incomes.index',
            'cta' => 'Abrir Receitas',
        ],
        [
            'num' => '02',
            'title' => 'Registrar Despesas Operacionais',
            'desc' => 'Registre combustível, alimentação, internet ou taxas no menu Despesas. Ao pagar com Saldo do App, o saldo é descontado automaticamente.',
            'route' => 'expenses.index',
            'cta' => 'Abrir Despesas',
        ],
        [
            'num' => '03',
            'title' => 'Gerenciar Saldo do App',
            'desc' => 'Use Adicionar Saldo para recargas e Registrar Uso para deduções. Use Mais Transações para Reembolsos ou Ajustes de Saldo.',
            'route' => 'maxim-wallet.index',
            'cta' => 'Abrir Saldo do App',
        ],
        [
            'num' => '04',
            'title' => 'Configurar Alocação de Fundos',
            'desc' => 'Reserve percentuais da receita mensal para Combustível, Poupança, Reserva de Emergência e Gastos Pessoais.',
            'route' => 'allocations.index',
            'cta' => 'Configurar Alocações',
        ],
        [
            'num' => '05',
            'title' => 'Acompanhar Relatórios e Exportar CSV',
            'desc' => 'Acesse Relatórios para visualizar o desempenho diário, semanal ou mensal com gráficos e exportação CSV / Excel.',
            'route' => 'reports.index',
            'cta' => 'Ver Relatórios',
        ],
    ],

    'help_cards' => [
        [
            'title' => 'Diferença no Saldo do App',
            'desc' => 'Se o saldo no DriverCash diferir do seu aplicativo de motorista, acesse Saldo do App → Mais Transações → Ajuste de Saldo.',
            'color' => 'emerald',
        ],
        [
            'title' => 'Instalar como App (PWA)',
            'desc' => 'Instale o DriverCash na tela inicial do Android ou no Windows pelo botão Instalar DriverCash na barra lateral.',
            'color' => 'blue',
        ],
        [
            'title' => 'Segurança da Conta e Senha',
            'desc' => 'Atualize seu nome, e-mail ou senha a qualquer momento em Configurações → Perfil e Segurança.',
            'color' => 'amber',
        ],
        [
            'title' => 'Reiniciar Registros do Zero',
            'desc' => 'Deseja começar um novo período do zero? Use Limpar Histórico de Transações em Configurações sem perder suas categorias.',
            'color' => 'rose',
        ],
    ],
    'help_more_title' => 'Ainda precisa de ajuda?',
    'help_more_desc' => 'Confira as perguntas frequentes ou siga nosso guia passo a passo.',
    'help_open_faq' => 'Abrir FAQ',
    'help_view_tutorial' => 'Ver Tutorial',

    'faq_items' => [
        [
            'q' => 'O DriverCash serve apenas para um aplicativo de corrida?',
            'a' => 'Não. O DriverCash é universal para todos os motoristas e entregadores de aplicativos (Maxim, Uber, 99, iFood, Gojek, Grab, etc.).',
        ],
        [
            'q' => 'Recarregar o Saldo do App conta como despesa operacional?',
            'a' => 'Não. A recarga é uma transferência para a carteira do app e continua sendo um ativo seu. Despesas só contam quando há gasto real.',
        ],
        [
            'q' => 'O que acontece ao registrar uma despesa paga via Saldo do App?',
            'a' => 'O DriverCash deduz automaticamente o valor da carteira do app e vincula a transação para evitar contagem dupla.',
        ],
        [
            'q' => 'Os modos Claro, Escuro e o Idioma são salvos automaticamente?',
            'a' => 'Sim. O tema fica salvo no localStorage e o idioma fica salvo na sua conta e cookie do navegador.',
        ],
        [
            'q' => 'Como baixar meus relatórios financeiros?',
            'a' => 'Abra Relatórios, selecione o período desejado e clique em Exportar CSV / Excel no topo direito.',
        ],
    ],

    'terms_sections' => [
        [
            'title' => '1. Escopo do Serviço',
            'body' => 'O DriverCash é um aplicativo de gestão financeira pessoal criado para ajudar motoristas online a controlar receitas, despesas, saldos e reservas.',
        ],
        [
            'title' => '2. Responsabilidade pelos Dados',
            'body' => 'Todos os valores são inseridos manualmente pelo usuário, que é responsável pela segurança da senha e precisão dos registros.',
        ],
        [
            'title' => '3. Disponibilidade e Atualizações',
            'body' => 'Trabalhamos para manter o sistema seguro, rápido e compatível em dispositivos móveis e desktop.',
        ],
        [
            'title' => '4. Independência de Plataformas',
            'body' => 'O DriverCash é uma ferramenta independente e não possui vínculo direto com provedores específicos de transporte ou entrega.',
        ],
    ],

    'privacy_sections' => [
        [
            'title' => '1. Dados Armazenados',
            'body' => 'O DriverCash armazena apenas dados básicos da conta (nome e e-mail) e os registros financeiros inseridos por você.',
        ],
        [
            'title' => '2. Isolamento e Segurança',
            'body' => 'Sua senha é criptografada com o padrão Laravel e todas as consultas são isoladas por conta de usuário.',
        ],
        [
            'title' => '3. Cache Offline PWA',
            'body' => 'O Service Worker armazena apenas arquivos estáticos. Dados financeiros privados e páginas de login nunca ficam em cache público.',
        ],
        [
            'title' => '4. Controle Total do Usuário',
            'body' => 'Você pode editar registros, exportar relatórios CSV, limpar o histórico ou excluir sua conta a qualquer momento em Configurações.',
        ],
    ],

    'about_description' => 'Gestão Financeira Inteligente para Motoristas Online — ajuda motoristas de todas as plataformas a acompanhar lucro líquido, custos operacionais, saldos e metas em tempo real.',
    'about_version_label' => 'Versão do App',
    'about_version_value' => 'v2.0 SaaS PWA',
    'about_lang_label' => 'Suporte de Idiomas',
    'about_lang_value' => '6 Idiomas Globais',
    'about_theme_label' => 'Suporte de Tema',
    'about_theme_value' => 'Modo Claro e Escuro',

    'rating_question' => 'Como está sendo sua experiência com o DriverCash?',
    'rating_subtitle' => 'Escolha uma nota de 1 a 5 estrelas',
    'rating_selected' => 'Sua escolha:',
    'rating_stars_unit' => 'Estrelas',
    'rating_feedback_label' => 'Sugestões ou Comentários (Opcional)',
    'rating_feedback_placeholder' => 'Conte o que você gosta ou sugira melhorias para o DriverCash...',
    'rating_submit' => 'Enviar Avaliação',
    'rating_success' => 'Obrigado! Sua avaliação de :stars estrelas é muito importante para o DriverCash.',
];

