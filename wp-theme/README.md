# Tema WordPress "IS Interseller" (blog)

Tema do blog com o mesmo cabeçalho, rodapé, cores e fontes do site institucional.

- `isinterseller/`: código do tema
- `isinterseller/assets/css/site.css`: cópia do `styles.css` do site. **A publicação automática sincroniza sozinha**, então não precisa copiar à mão.
- `isinterseller/assets/css/blog.css`: estilos próprios do blog (lista, artigo, busca, paginação, chamada para o diagnóstico)

## O que o tema mostra

| Endereço | Conteúdo |
|---|---|
| Página definida como "Página de posts" (ex.: `/blog/`) | Lista de artigos em cards, com busca e filtro por categoria |
| Cada artigo | Título, data, tempo de leitura, foto de capa, texto, botões de compartilhar, chamada para o diagnóstico e 3 artigos relacionados |
| Categorias e busca | Mesmo layout da lista |
| Páginas (ex.: Política de Privacidade) | Título e texto |
| Endereço inexistente | Página 404 com busca |

Comentários não são exibidos.

## Atualizações (automáticas)

Desde 10/12/2026, cada merge na `main` envia o tema direto para `public_html/wp-content/themes/isinterseller` (workflow "Publicar no isinterseller.com.br"):
- o `site.css` é sincronizado com o `styles.css` do site;
- a versão do tema ganha o código do commit (ex.: `1.0.7-abc1234`), para os navegadores baixarem os estilos novos;
- se algum arquivo PHP do tema tiver erro, nada é publicado.

**Não é mais preciso enviar o .zip pelo WordPress.** As instruções abaixo ficam como referência para uma instalação do zero.

## Instalação (sem afetar o site)

1. Baixe `isinterseller-tema.zip`.
2. No WordPress: **Aparência › Temas › Adicionar tema › Enviar tema**, escolha o .zip e clique em **Instalar agora**.
3. **Não clique em "Ativar".** Clique em **Visualizar** (Live Preview) para ver o blog com o tema novo. Só você, logado, vê a prévia.
   Na prévia, navegue pelo menu Blog, abra artigos, categorias e faça uma busca.

As páginas antigas do Bridge (/corporativo/, /individual/ etc.) podem aparecer com códigos estranhos na prévia: elas usam elementos exclusivos do Bridge e serão redirecionadas para o site novo no lançamento.

## Ativação (no dia do lançamento)

1. Backup completo (cPanel › Backup).
2. **Configurações › Leitura**: "Sua página inicial exibe" = **Uma página estática**; "Página de posts" = **Blog**.
   (A home `isinterseller.com.br/` passa a ser o site novo, servido pelo `index.html`.)
3. **Aparência › Temas**: ativar **IS Interseller**.
4. Opcional: **Configurações › Geral › Ícone do site** para o favicon (o tema já traz um).
5. Opcional: plugin "Regenerate Thumbnails" para recortar as fotos antigas no tamanho dos cards (o tema já ajusta as imagens sem isso).

Para voltar atrás: **Aparência › Temas › ativar Bridge**.
