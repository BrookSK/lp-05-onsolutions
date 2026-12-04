<?php
// Padrões desta LP (versionado). O que for salvo no painel fica em admin/data/config.php.
$json = <<<'JSON'
{
  "site": {
    "name": "ON Solutions Brasil",
    "url": "https://onsolutionsbrasil.com.br/lp/automacao-de-processos/",
    "lang": "pt-BR",
    "locale": "pt_BR"
  },
  "seo": {
    "title": "Automação de Processos Empresariais | ON Solutions Brasil",
    "description": "Automação de processos para relatórios, e-mails, avisos e cobranças no piloto automático, sem esquecimento e sem erro. Peça orçamento no WhatsApp.",
    "keywords": "automação de processos, automação empresarial, automatizar processos, automação de relatórios, automação de cobranças, rpa, automação de tarefas repetitivas",
    "author": "ON Solutions Brasil",
    "robots_index": true,
    "robots_follow": true,
    "max_snippet": true,
    "hreflang": true,
    "legal_robots": "noindex,follow",
    "og_title": "Automação de Processos Empresariais | ON Solutions Brasil",
    "og_description": "Automação de processos para relatórios, e-mails, avisos e cobranças no piloto automático, sem esquecimento e sem erro. Peça orçamento no WhatsApp.",
    "og_image": "og-image.png",
    "og_image_alt": "Automação de processos | ON Solutions Brasil",
    "og_image_wide": true
  },
  "schema": {
    "enabled": true,
    "org_name": "ON Solutions Brasil",
    "org_url": "https://onsolutionsbrasil.com.br/",
    "org_logo": "assets/logo.png",
    "phone": "+55 11 97224-3329",
    "contact_phone": "+55 11 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "country": "BR",
    "service_name": "Automação de processos",
    "service_type": "Automação de processos empresariais",
    "area_served": "Brasil",
    "faq": true
  },
  "contact": {
    "wa_number": "5511972243329",
    "wa_display": "(11) 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "append_origin": true,
    "display_orig": "(11) 97224-3329",
    "email_orig": "contato@onsolutionsbrasil.com.br"
  },
  "smtp": {
    "port": "587",
    "secure": "tls",
    "from_name": "ON Solutions Brasil",
    "from_email": "contato@onsolutionsbrasil.com.br",
    "reply_to": "contato@onsolutionsbrasil.com.br",
    "notify_to": "contato@onsolutionsbrasil.com.br"
  },
  "sitemap": {
    "enabled": true
  },
  "admin": {
    "user": "admin",
    "hash": "$2y$12$uXHf966Q/odpHKCo6CoqDu56OmGmMvHaMQz8gWhz2Nr1RuI61U8Jm"
  }
}
JSON;
return json_decode($json, true);
