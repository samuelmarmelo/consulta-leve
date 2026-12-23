# Changelog

Formato: [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/).
Versões: [SemVer](https://semver.org/lang/pt-BR/).

## [0.2.1] - 2026-12-23

### Segurança

- Com o plugin desativado e uma atualização já oferecida, o WordPress podia
  instalar o pacote sem conferir a assinatura. Agora ele não baixa nada.
- Atualização automática: as 48 h contam também da data dos arquivos, e só valem
  para a versão que o WordPress vai instalar.

### Alterado

- Arquivos do pacote idênticos aos do repositório, também quando a versão é
  montada no Windows.
- Chave de assinatura nova (chave 2, 2026-12-23), ao lado da chave 1. Esta
  versão sai assinada pela chave 2: sites com 0.1.0 não a aceitam sozinhos.
  Instale esta versão uma vez à mão (Plugins, Adicionar novo, Enviar plugin);
  as seguintes chegam sozinhas.

## [0.2.0] - 2026-11-25

### Adicionado
- Cron real: chave opcional, desligada por padrão, que desliga o WP-Cron das
  visitas sem editar o `wp-config.php`. Só liga com um cron externo visto nos
  últimos 30 minutos e volta sozinha ao WP-Cron das visitas se ele sumir por
  60 minutos.
- Diagnóstico: `cron_origem` e `cron_estado` dizem se `DISABLE_WP_CRON` veio
  do `wp-config.php` ou deste plugin; alerta de cron externo parado.
- Cabeçalhos de segurança opcionais, todos desligados por padrão e enviados
  pelo PHP: `X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options`,
  `Content-Security-Policy: upgrade-insecure-requests` e HSTS. Cabeçalho já
  presente nunca é trocado; o tema dispensa com `cabecalhos`.
- Os mesmos cabeçalhos também no `.htaccess` (`cab_htaccess`), opcional e
  desligado por padrão, em Apache ou LiteSpeed: bloco próprio de lista
  fechada, ensaio em pasta à parte, cópia, conferência por pedidos ao próprio site, volta automática e
  retomada de escrita interrompida. Estado no painel e no diagnóstico.

### Alterado
- O formulário geral do painel não muda chaves com formulário próprio.

## [0.1.0] - 2026-11-16

Primeira versão.

### Adicionado
- Núcleo: carregador SafeWidget, configuração saneada, coexistência com o
  tema, trava por opção, cache versionado e registro de ações.
- Consultas: argumentos enxutos por perfil, teto para `-1`, carga em lote,
  paginação por cursor assinado, contagens em cache e lotes por cursor de ID.
- Índices conferidos em `wp_posts` e `wp_postmeta`, criados só à mão.
- Tabela de busca própria com FULLTEXT e reserva LIKE.
- Busca do site contida, `noindex`, limite por IP, rota REST de busca
  rápida com ETag e shortcode `[consulta_leve_busca]`.
- Perfil de consultas por cabeçalho, diagnóstico do banco, contador na
  barra do admin, painel em Ferramentas e comandos WP-CLI.
- Atualizador por versões assinadas (Ed25519) e release assinada.
