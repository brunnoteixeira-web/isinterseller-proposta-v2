# Checklist de lançamento: de novo.isinterseller.com.br para isinterseller.com.br

> **Lançado em 10/12/2026.** Este arquivo fica como registro e como roteiro para refazer a configuração, se necessário.

Como funciona depois do lançamento, na pasta `public_html` da HostGator:

- `isinterseller.com.br/` abre a **home nova** (`index.html`)
- artigos, `/blog/`, `/wp-admin` e demais endereços continuam com o **WordPress**, agora com o tema **IS Interseller**
- páginas antigas (`/corporativo/`, `/individual/` etc.) redirecionam (301) para as seções da home nova
- `novo.isinterseller.com.br` continua como **ambiente de teste**, sempre fora do Google

A pasta `public_html` foi conferida: nenhum arquivo do site novo tem o mesmo nome de um arquivo do WordPress (não existem `index.html`, `styles.css`, `app.js`, `enviar.php`, `privacidade.html`, `favicon.ico` nem a pasta `assets/`). O único arquivo em comum é o `.htaccess`, ajustado à mão no passo 3.

## 1. Preparação (antes do dia)

- [ ] **cPanel › Contas FTP**: criar a conta `site` (domínio `isinterseller.com.br`), diretório **`public_html`**, senha forte
- [ ] **GitHub › Settings › Secrets and variables › Actions**: criar `FTP_PROD_USERNAME` (`site@isinterseller.com.br`) e `FTP_PROD_PASSWORD`
- [ ] Tema **IS Interseller** instalado no WordPress (sem ativar) e conferido pelo "Visualizar"

## 2. Backup (no dia)

- [ ] **Softaculous › WordPress Manager › Backup** (arquivos + banco de dados)

## 3. Ajustar o `.htaccess` do WordPress (uma vez, à mão)

No **Gerenciador de arquivos**, abra `public_html/.htaccess` com **Editar** e cole o bloco abaixo **na primeira linha, antes de `# BEGIN WordPress`**. Não apague nada do que já existe (o bloco do WordPress e o do PHP do cPanel continuam iguais).

```apache
# BEGIN IS Interseller (site novo)
<IfModule mod_rewrite.c>
RewriteEngine On

# HTTPS e endereço sem "www" (só no domínio principal)
RewriteCond %{HTTP_HOST} ^(www\.)?isinterseller\.com\.br$ [NC]
RewriteCond %{HTTPS} !=on [OR]
RewriteCond %{HTTP_HOST} ^www\. [NC]
RewriteRule ^ https://isinterseller.com.br%{REQUEST_URI} [L,R=301]

# Páginas antigas -> seções da home nova
RewriteRule ^corporativo/?$       /#empresariais [R=301,NE,L]
RewriteRule ^individual/?$        /#para-voce    [R=301,NE,L]
RewriteRule ^servicos-produtos/?$ /#empresariais [R=301,NE,L]
RewriteRule ^sobre-nos/?$         /#sobre        [R=301,NE,L]
RewriteRule ^parceiros/?$         /#sobre        [R=301,NE,L]
RewriteRule ^contato/?$           /#contato      [R=301,NE,L]
RewriteRule ^category/blog/?$     /blog/         [R=301,L]

# A raiz do domínio abre a home nova (index.html).
# Endereços com parâmetros do WordPress (busca, prévia de post etc.) continuam no WordPress.
RewriteCond %{HTTP_HOST} ^isinterseller\.com\.br$ [NC]
RewriteCond %{QUERY_STRING} !(^|&)(s|p|page_id|preview|feed|cat|tag|author|attachment_id|m|post_type|rest_route)= [NC]
RewriteRule ^$ /index.html [L]

# Busca, prévias e demais parâmetros do WordPress na raiz vão direto para o WordPress
# (na HostGator o servidor prefere o index.html na raiz; sem esta regra a busca do blog abria a home)
RewriteCond %{HTTP_HOST} ^isinterseller\.com\.br$ [NC]
RewriteCond %{QUERY_STRING} (^|&)(s|p|page_id|preview|feed|cat|tag|author|attachment_id|m|post_type|rest_route)= [NC]
RewriteRule ^$ /index.php [L]
</IfModule>

# Arquivos internos do projeto não podem ser abertos pelo navegador
<FilesMatch "\.(md|yml|yaml)$">
  Require all denied
</FilesMatch>

# Cache do navegador e compressão
<IfModule mod_expires.c>
  ExpiresActive On
  ExpiresByType image/webp "access plus 30 days"
  ExpiresByType image/jpeg "access plus 30 days"
  ExpiresByType image/png "access plus 30 days"
  ExpiresByType text/css "access plus 7 days"
  ExpiresByType application/javascript "access plus 7 days"
</IfModule>
<IfModule mod_deflate.c>
  AddOutputFilterByType DEFLATE text/html text/css application/javascript application/json image/svg+xml
</IfModule>
# END IS Interseller (site novo)
```

Até o passo 4, nada muda para o visitante na raiz: ela só abre a home nova depois que o `index.html` for enviado. (Os redirecionamentos das páginas antigas já passam a valer.)

## 4. Publicar a home nova

- [ ] **GitHub › Actions › "Publicar no isinterseller.com.br" › Run workflow**, digitar `PUBLICAR` e confirmar
- [ ] A publicação tira o `noindex`, troca `novo.isinterseller.com.br` por `isinterseller.com.br` e envia os arquivos para `public_html`, **sem apagar nada do WordPress** e **sem enviar `.htaccess`**

## 5. WordPress

- [ ] **Aparência › Temas**: ativar **IS Interseller**
- [ ] **Páginas › Adicionar nova página**: criar a página **Blog** (vazia, endereço `/blog/`), se ainda não existir
- [ ] **Configurações › Leitura**: "Sua página inicial exibe" = **Uma página estática**; Página inicial = a página atual da home; **Página de posts = Blog**
- [ ] **Configurações › Links permanentes**: clicar em **Salvar alterações** (só para atualizar as regras, sem mudar nada)
- [ ] **Páginas antigas** (Corporativo, Individual, Serviços e Produtos, Sobre Nós, Parceiros, Contato): no Yoast, marcar **não indexar**, para saírem do sitemap (os redirecionamentos continuam funcionando)

## 6. Testes

- [ ] `https://isinterseller.com.br/` abre a home nova; `http://` e `www.` redirecionam para `https://isinterseller.com.br/`
- [ ] "Benefícios em pauta" mostra os 3 artigos mais recentes, com foto
- [ ] Formulário de contato: enviar um teste e conferir o e-mail
- [ ] `/blog/`, um artigo, uma categoria, a busca do blog, `/privacidade.html` e `/wp-admin` funcionando
- [ ] `/corporativo/`, `/contato/` e `/category/blog/` redirecionam
- [ ] Colar o link no WhatsApp e conferir a prévia

**Se algo der errado:** apagar `index.html` de `public_html` faz o WordPress voltar a responder pela raiz na hora; reativar o tema Bridge desfaz a troca do blog. Em último caso, restaurar o backup do Softaculous.

## 7. Google

- [ ] **Google Search Console**: enviar `https://isinterseller.com.br/sitemap_index.xml` e pedir a indexação da home
- [ ] **Google Analytics**: código GA4 na home nova (assim que o ID estiver disponível)
- [ ] **Google Business Profile**: conferir site, endereço e telefone
- [ ] Acompanhar erros 404 no Search Console nas primeiras semanas

## 8. Depois do lançamento

- [ ] Atualizar o PHP no cPanel (hoje 7.4) após testar o WordPress
- [ ] Remover plugins que só serviam ao tema Bridge (Slider Revolution, LayerSlider, Carousel Slider, Qode Slider etc.)
- [ ] Apagar a pasta vazia `public_html/novo` (criada na tentativa de mudar a pasta do subdomínio)
