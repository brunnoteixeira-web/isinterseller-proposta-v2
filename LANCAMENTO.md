# Checklist de lançamento: de novo.isinterseller.com.br para isinterseller.com.br

O site está hoje em **ambiente de teste** (`novo.isinterseller.com.br`), fora do Google de propósito.
Antes de trocar o domínio principal, siga esta lista.

## 1. Tirar o site do modo de teste

- [ ] `index.html`: remover a linha `<meta name="robots" content="noindex, nofollow" />`
- [ ] `index.html`: em `og:url` e `og:image`, trocar `novo.isinterseller.com.br` por `isinterseller.com.br`
- [ ] `.htaccess`: remover o bloco `Header set X-Robots-Tag "noindex, nofollow"`

## 2. Publicar na pasta principal sem derrubar o blog

O WordPress (blog com 118 artigos) está em `public_html`. **Os artigos precisam continuar nos mesmos endereços.**

- [ ] Fazer backup completo de `public_html` (cPanel › Backup)
- [ ] **Não sobrescrever o `.htaccess` do WordPress.** Copiar para ele apenas os blocos necessários (HTTPS, cache, compressão, redirecionamentos)
- [ ] Conferir se não há arquivos com o mesmo nome em `public_html` (`index.html`, `styles.css`, `app.js`, `favicon.ico`, pasta `assets/`)
- [ ] Garantir que a home abra o `index.html` novo e que os artigos continuem abrindo pelo WordPress
- [ ] Atualizar `FTP_DIR` no GitHub (ou a conta FTP) para a nova pasta de destino

## 3. Redirecionamentos 301 das páginas antigas

Adicionar ao `.htaccess` do WordPress, **antes** do bloco `# BEGIN WordPress`:

```apache
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule ^corporativo/?$       /#empresariais [R=301,NE,L]
RewriteRule ^individual/?$        /#para-voce    [R=301,NE,L]
RewriteRule ^servicos-produtos/?$ /#empresariais [R=301,NE,L]
RewriteRule ^sobre-nos/?$         /#sobre        [R=301,NE,L]
RewriteRule ^parceiros/?$         /#sobre        [R=301,NE,L]
RewriteRule ^contato/?$           /#contato      [R=301,NE,L]
RewriteRule ^category/blog/?$     /blog/         [R=301,L]
</IfModule>
```

## 4. Google

- [ ] `robots.txt` liberando o site e apontando o sitemap
- [ ] `sitemap.xml` com a home + artigos do blog (o plugin Yoast do WordPress já gera os dos artigos)
- [ ] Google Search Console: enviar o sitemap e acompanhar erros 404 nas primeiras semanas
- [ ] Teste de pesquisa avançada (https://search.google.com/test/rich-results) com a home
- [ ] Google Business Profile: conferir site, endereço e telefone

## 5. Depois do lançamento

- [ ] Testar o formulário de contato no domínio principal
- [ ] Compartilhar o link no WhatsApp e conferir a prévia
- [ ] Desativar ou manter `novo.isinterseller.com.br` apenas como ambiente de teste (sempre com `noindex`)
