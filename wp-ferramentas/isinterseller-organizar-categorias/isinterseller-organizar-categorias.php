<?php
/**
 * Plugin Name: IS Interseller – Organizar categorias do blog
 * Description: Ferramenta de uso único. Cria as categorias do blog e vincula os 118 artigos a elas. Mostra uma prévia antes de aplicar. Depois de usar, desative e exclua.
 * Version: 1.0.0
 * Author: IS Interseller
 * Requires PHP: 7.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function isi_cat_categorias() {
	return array(
		'plano-de-saude' => array( 'nome' => 'Plano de Saúde e Odonto', 'descricao' => 'Planos de saúde e odontológicos: coberturas, reajustes, coparticipação, tendências e contratação para empresas e famílias.' ),
		'beneficios-corporativos' => array( 'nome' => 'Benefícios Corporativos', 'descricao' => 'Gestão de benefícios, retenção de talentos, turnover e planejamento do pacote de benefícios da empresa.' ),
		'saude-e-bem-estar' => array( 'nome' => 'Saúde e Bem-estar', 'descricao' => 'Saúde preventiva, saúde mental, saúde ocupacional e campanhas de conscientização nas empresas.' ),
		'campanhas-de-saude' => array( 'nome' => 'Campanhas de Saúde', 'descricao' => 'Meses de conscientização (Janeiro Branco, Setembro Amarelo, Outubro Rosa, Novembro Azul e outros) e como levá-los para dentro da empresa.' ),
		'seguros-e-previdencia' => array( 'nome' => 'Seguros e Previdência', 'descricao' => 'Seguro de vida, auto, pet, viagem, empresarial, responsabilidade civil, previdência e planejamento financeiro.' ),
		'rh-e-gestao' => array( 'nome' => 'RH e Gestão', 'descricao' => 'Desafios do RH, produtividade, legislação e gestão de pessoas.' ),
		'novidades-da-is' => array( 'nome' => 'Novidades da IS', 'descricao' => 'Notícias, eventos e serviços da IS Interseller.' )
	);
}

function isi_cat_artigos() {
	return array(
		'convenio-cobre-testes-de-covid' => 'plano-de-saude',
		'apolice-de-seguro-odontologico' => 'plano-de-saude',
		'seguro-saude-o-que-sua-empresa-precisa-saber-ao-contratar' => 'plano-de-saude',
		'como-ficam-os-planos-de-saude-apos-a-suspensao-do-reajuste' => 'plano-de-saude',
		'o-que-meu-plano-de-saude-e-odontologicos-sao-obrigados-a-cobrir-2' => 'plano-de-saude',
		'reajustes-dos-planos-de-saude' => 'plano-de-saude',
		'por-que-ter-um-seguro-saude-para-sua-familia-na-pandemia' => 'plano-de-saude',
		'tratamento-dental' => 'plano-de-saude',
		'voce-sabia-que-convenio-medico-para-empresas-tambem-diminui-a-carga-tributaria-leia-a-legenda-e-fique-por-dentro' => 'plano-de-saude',
		'o-que-e-coparticipacao-e-qual-o-beneficio-para-quem-tem-plano-de-saude' => 'plano-de-saude',
		'5-principais-fraudes-em-planos-de-saude-como-se-previnir' => 'plano-de-saude',
		'por-que-sua-empresa-precisa-de-um-seguro-saude-empresarial-agora-leia-o-artigo' => 'plano-de-saude',
		'cuide-da-sua-saude-bucal-antes-que-seja-tarde-leia-o-atigo' => 'plano-de-saude',
		'como-os-planos-de-saude-devem-mudar-ate-2026-e-o-que-sua-empresa-pode-fazer-agora' => 'plano-de-saude',
		'tendencias-dos-planos-de-saude-para-empresas-em-2026-prepare-seu-rh-agora' => 'plano-de-saude',
		'programa-de-beneficios-para-reter-talentos-na-empresa' => 'beneficios-corporativos',
		'beneficio-farmacia-por-que-oferecer-essa-vantagem-aos-seus-colaboradores' => 'beneficios-corporativos',
		'vantagens-consultoria-beneficios' => 'beneficios-corporativos',
		'beneficios-flexiveis' => 'beneficios-corporativos',
		'de-acordo-com-o-psychiatric-times-os-transtornos-mentais-estao-aumentando-em-todos-os-paises-do-mundo-e-custarao-a-economia-global-us-16-trilhoes-ate-2030-sua-empresa-oferece-programas-de-beneficio' => 'beneficios-corporativos',
		'perder-colaboradores-ou-aumentar-a-produtividade' => 'beneficios-corporativos',
		'pronto-para-2025-garanta-o-bem-estar-dos-seus-colaboradores-com-beneficios-que-fazem-a-diferenca' => 'beneficios-corporativos',
		'esta-cuidando-bem-da-sua-equipe-o-beneficio-certo-pode-transformar-o-clima-organizacional-leia-o-artigo' => 'beneficios-corporativos',
		'reduza-as-taxas-de-turnover-da-sua-empresa' => 'beneficios-corporativos',
		'como-saber-se-sua-empresa-esta-perdendo-talentos-por-falta-de-beneficios-adequados-leia-o-artigo' => 'beneficios-corporativos',
		'o-segredo-das-empresas-com-alta-retencao-que-ninguem-nunca-te-contou' => 'beneficios-corporativos',
		'planejamento-estrategico-de-beneficios-como-o-inicio-do-ano-pode-redefinir-resultados-no-rh' => 'beneficios-corporativos',
		'planejamento-de-beneficios-como-alinhar-cuidado-orcamento-e-cultura' => 'beneficios-corporativos',
		'como-o-rh-pode-transformar-beneficios-em-estrategia-de-retencao' => 'beneficios-corporativos',
		'tendencias-de-gestao-de-beneficios-para-empresas-medias-em-2026' => 'beneficios-corporativos',
		'beneficios-corporativos-e-retencao-de-talentos-por-que-eles-sao-decisivos-para-a-permanencia-dos-colaboradores' => 'beneficios-corporativos',
		'beneficios-corporativos-como-estrategia-de-retencao-o-que-o-rh-precisa-considerar' => 'beneficios-corporativos',
		'beneficios-que-retem-pessoas' => 'beneficios-corporativos',
		'seguranca-para-os-colaboradores-e-seguranca-tambem-para-a-empresa' => 'beneficios-corporativos',
		'seguro-de-vida-e-covid-19-seu-seguro-cobre-obito-durante-a-pandemia' => 'seguros-e-previdencia',
		'o-que-voce-precisa-saber-antes-de-viajar-para-o-exterior' => 'seguros-e-previdencia',
		'como-proteger-ainda-mais-o-meu-pet' => 'seguros-e-previdencia',
		'qual-a-importancia-de-se-contratar-um-seguro-de-automovel' => 'seguros-e-previdencia',
		'a-historia-do-seguro-como-ele-surgiu' => 'seguros-e-previdencia',
		'o-que-fazer-em-caso-de-sinistro-is-interseller' => 'seguros-e-previdencia',
		'quais-as-vantagens-de-contar-com-uma-corretora-de-seguros' => 'seguros-e-previdencia',
		'qual-e-o-melhor-seguro-de-vida-para-voce-parte-1' => 'seguros-e-previdencia',
		'como-fazer-uma-boa-gestao-financeira' => 'seguros-e-previdencia',
		'qual-e-o-melhor-seguro-de-vida-para-voce-parte-2' => 'seguros-e-previdencia',
		'previdencia-privada-quais-os-beneficios-de-investir' => 'seguros-e-previdencia',
		'vantagens-do-seguro-pet' => 'seguros-e-previdencia',
		'segurodeequipamentos-homeoffice' => 'seguros-e-previdencia',
		'seguro-responsabilidade-civil' => 'seguros-e-previdencia',
		'seguro-empresarial' => 'seguros-e-previdencia',
		'seguros-corporativos' => 'seguros-e-previdencia',
		'segurodevida' => 'seguros-e-previdencia',
		'planejamento-financeiro' => 'seguros-e-previdencia',
		'bati-meu-carro-o-que-fazer' => 'seguros-e-previdencia',
		'seguro-de-vida-empresarial-um-investimento-que-protege-sua-empresa-e-seus-colaboradores' => 'seguros-e-previdencia',
		'a-previdencia-privada-corporativa' => 'seguros-e-previdencia',
		'lei-geral-de-protecao-de-dados-lgpd' => 'rh-e-gestao',
		'produtividade-x-pandemia-como-ajudar-os-funcionarios' => 'rh-e-gestao',
		'os-desafios-do-rh-na-pandemia-entenda-a-sua-importancia' => 'rh-e-gestao',
		'mudancas-para-o-rh-o-que-mudou-na-hora-de-contratar-e-demitir' => 'rh-e-gestao',
		'como-proteger-dados-internet' => 'rh-e-gestao',
		'voce-sabia-que-a-gestao-de-tempo-no-trabalho-e-a-principal-atividade-responsavel-pelo-bom-funcionamento-de-uma-empresa' => 'rh-e-gestao',
		'exame-admissional-e-uma-importante-ferramenta-de-prevencao-entenda-o-porque' => 'rh-e-gestao',
		'solucoes-praticas-e-seguras-para-a-sua-empresa' => 'novidades-da-is',
		'patrocinadora-rh-summit-21' => 'novidades-da-is',
		'a-nova-is' => 'novidades-da-is',
		'conte-conosco-para-cuidar-dos-beneficios-dos-seus-colaboradores-somos-a-melhor-opcao-para-sua-empresa' => 'novidades-da-is',
		'nos-proporcionamos-um-atendimento-de-qualidade-adaptado-as-necessidades-da-sua-equipe' => 'novidades-da-is',
		'is-in-company-como-investir-em-acoes-pensando-no-bem-estar-dos-funcionarios' => 'novidades-da-is',
		'o-que-e-o-programa-is-in-company-leia-o-artigo' => 'novidades-da-is',
		'alongamentos-para-fazer-em-casa-e-ter-uma-vida-saudavel-na-quarentena' => 'saude-e-bem-estar',
		'saude-preventiva-veja-a-sua-importancia' => 'saude-e-bem-estar',
		'a-importancia-de-cuidar-da-saude-mental' => 'saude-e-bem-estar',
		'saude-mental-na-pandemia-qual-o-papel-da-empresa' => 'saude-e-bem-estar',
		'ergonomia-trabalho' => 'saude-e-bem-estar',
		'setembro-amarelo' => 'campanhas-de-saude',
		'porque-devo-me-vacinar' => 'saude-e-bem-estar',
		'saude-mental' => 'saude-e-bem-estar',
		'de-acordo-com-o-instituto-nacional-de-cancer-inca-o-cancer-do-colo-do-utero-e-a-4a-maior-causa-de-morte-de-mulheres-por-cancer-no-brasil' => 'saude-e-bem-estar',
		'maio-vermelho-entenda-como-as-hepatites-virais-sao-transmitidas-e-proteja-se-a-prevencao-e-sempre-o-melhor-caminho' => 'campanhas-de-saude',
		'hormonios-podem-influenciar-os-niveis-de-ansiedade-confira-na-legenda' => 'saude-e-bem-estar',
		'junho-vermelho-lute-por-essa-causa-ajude-a-aumentar-o-numero-de-doacoes-e-estoque-de-hemocentros-por-todo-o-pais-leia-a-legenda-e-saiba-como' => 'campanhas-de-saude',
		'julho-amarelo-conheca-as-medidas-de-prevencao-contra-hepatites-virais-e-cancer-osseo' => 'campanhas-de-saude',
		'descubra-por-que-a-gordura-trans-e-tao-perigosa-para-a-saude-e-como-reduzir-seu-consumo-pode-prevenir-doencas-cardiacas' => 'saude-e-bem-estar',
		'infeccoes-sexualmente-transmissiveis-como-as-empresas-podem-ajudar-na-prevencao-e-conscientizacao-leia-a-legenda-e-fique-por-dentro' => 'saude-e-bem-estar',
		'setembro-amarelo-unindo-forcas-pela-prevencao-do-suicidio-e-pela-saude-mental-sua-empresa-pode-fazer-a-diferenca' => 'campanhas-de-saude',
		'compromisso-com-a-saude-e-cuidado-no-outubro-rosa-juntos-pela-conscientizacao-e-prevencao' => 'campanhas-de-saude',
		'voce-sabe-a-importancia-da-saude-ocupacional-cuide-do-bem-estar-dos-seus-colaboradores-com-a-is-interseller' => 'saude-e-bem-estar',
		'novembro-azul-a-cor-mudou-mas-sua-empresa-pode-fazer-a-diferenca-leia-a-legenda' => 'campanhas-de-saude',
		'dezembro-laranja-pele-cuidada-e-pele-bem-protegida-mes-da-prevencao-do-cancer-de-pele' => 'campanhas-de-saude',
		'dezembro-vermelho-mes-de-luta-e-conscientizacao-contra-a-aids' => 'campanhas-de-saude',
		'janeiro-branco-quem-cuida-da-mente-cuida-da-vida' => 'campanhas-de-saude',
		'fevereiro-roxo-sua-empresa-pode-ajudar-no-combate-ao-mal-de-alzheimer' => 'campanhas-de-saude',
		'o-mes-de-marco-marca-um-periodo-de-atencao-especial-a-saude-da-mulher-leia-a-legenda' => 'campanhas-de-saude',
		'por-que-investir-na-saude-do-funcionario' => 'saude-e-bem-estar',
		'dia-mundial-da-saude-qual-e-o-real-objetivo-desta-data' => 'campanhas-de-saude',
		'maio-vermelho-mes-da-luta-contra-o-cancer-de-boca-como-se-previnir-leia-a-legenda' => 'campanhas-de-saude',
		'a-esperanca-de-alguem-esta-no-seu-sangue-texto-secundario-o-que-e-preciso-saber-para-doar' => 'campanhas-de-saude',
		'quais-sao-as-consequencias-de-nao-investir-na-saude-dos-seus-colaboradores-dia-nacional-da-saude' => 'campanhas-de-saude',
		'qual-a-importancia-do-setembro-amarelo-nas-empresas-leia-o-artigo' => 'campanhas-de-saude',
		'previnir-e-proteger-voce-sabia-que-pequenos-cuidado-podem-salvar-vidas-outubro-rosa' => 'campanhas-de-saude',
		'3-dicas-de-prevencao-do-novembro-azul-para-sua-empresa-leia-o-artigo' => 'campanhas-de-saude',
		'dezembro-vermelho-juntos-na-luta-contra-a-aids-voce-sabe-a-importancia-da-prevencao' => 'campanhas-de-saude',
		'janeiro-branco-inicie-o-ano-com-foco-no-seu-bem-estar-a-importancia-de-cuidar-da-mente-em-2024-leia-o-artigo' => 'campanhas-de-saude',
		'por-que-investir-em-saude-preventiva-pode-reduzir-custos-e-aumentar-a-produtividade-leia-o-artigo' => 'saude-e-bem-estar',
		'a-sua-empresa-apoia-a-saude-ocupacional-leia-o-artigo' => 'saude-e-bem-estar',
		'abril-verde-mes-dedicado-a-prevencao-de-acidentes-de-trabalhoe-e-doencas-ocupacionais-trabalhar-sim-adocer-nao-por-ambientes-e-trabalho-seguros-e-e-saudaveis-conte-conosco' => 'campanhas-de-saude',
		'a-sua-empresa-apoia-a-saude-ocupacional-leia-o-artigo-2' => 'saude-e-bem-estar',
		'5-dicas-para-proteger-seus-olhos-durante-o-expediente-leia-o-artigo' => 'saude-e-bem-estar',
		'blog-acidentes-de-trabalho-nao-acontecem-por-acaso-leia-o-artigo' => 'saude-e-bem-estar',
		'comece-agosto-cuidando-de-quem-faz-sua-empresa-crescer-leia-o-artigo' => 'campanhas-de-saude',
		'por-que-sua-empresa-precisa-normalizar-o-cuidado-com-a-saude-emocional' => 'saude-e-bem-estar',
		'setembro-amarelo-como-sua-empresa-pode-salvar-vidas-mes-de-conscientizacao-e-prevencao-ao-suicidio-leia-o-artigo' => 'campanhas-de-saude',
		'outubro-rosa-nas-empresas-como-estruturar-campanhas-internas-com-impacto-real' => 'campanhas-de-saude',
		'como-estruturar-campanhas-internas-eficazes-para-saude-corporativa' => 'campanhas-de-saude',
		'dezembro-vermelho-nas-empresas-prevencao-e-acolhimento-no-ambiente-de-trabalho' => 'campanhas-de-saude',
		'como-estruturar-campanhas-de-conscientizacao-com-impacto-real' => 'campanhas-de-saude',
		'julho-amarelo-mes-de-luta-contra-hepatites-virais' => 'campanhas-de-saude',
		'alem-da-conscientizacao-a-responsabilidade-do-rh-na-saude-preventiva-da-mulher' => 'saude-e-bem-estar'
	);
}

/**
 * Monta a prévia (ou aplica, se $aplicar = true).
 */
function isi_cat_processar( $aplicar = false ) {
	$categorias = isi_cat_categorias();
	$ids        = array();
	$resultado  = array(
		'categorias' => array(),
		'artigos'    => array(),
		'faltando'   => array(),
	);

	foreach ( $categorias as $slug => $dados ) {
		$termo = get_term_by( 'slug', $slug, 'category' );
		if ( $termo ) {
			$ids[ $slug ]                      = (int) $termo->term_id;
			$resultado['categorias'][ $slug ] = 'já existe';
		} elseif ( $aplicar ) {
			$novo = wp_insert_term( $dados['nome'], 'category', array( 'slug' => $slug, 'description' => $dados['descricao'] ) );
			if ( is_wp_error( $novo ) ) {
				$resultado['categorias'][ $slug ] = 'erro: ' . $novo->get_error_message();
				continue;
			}
			$ids[ $slug ]                      = (int) $novo['term_id'];
			$resultado['categorias'][ $slug ] = 'criada';
		} else {
			$resultado['categorias'][ $slug ] = 'será criada';
		}
	}

	foreach ( isi_cat_artigos() as $post_slug => $cat_slug ) {
		$post = get_page_by_path( $post_slug, OBJECT, 'post' );
		if ( ! $post ) {
			$resultado['faltando'][] = $post_slug;
			continue;
		}
		$atuais = wp_get_post_categories( $post->ID, array( 'fields' => 'names' ) );
		$status = 'será vinculado';
		if ( $aplicar && isset( $ids[ $cat_slug ] ) ) {
			// Acrescenta a nova categoria sem remover as atuais (ex.: "Blog").
			wp_set_post_categories( $post->ID, array( $ids[ $cat_slug ] ), true );
			$status = 'vinculado';
		}
		$resultado['artigos'][] = array(
			'titulo'  => get_the_title( $post ),
			'link'    => get_permalink( $post ),
			'atuais'  => implode( ', ', $atuais ),
			'nova'    => $categorias[ $cat_slug ]['nome'],
			'status'  => $status,
		);
	}

	return $resultado;
}

function isi_cat_menu() {
	add_management_page( 'Organizar categorias do blog', 'Organizar categorias', 'manage_categories', 'isi-organizar-categorias', 'isi_cat_pagina' );
}
add_action( 'admin_menu', 'isi_cat_menu' );

function isi_cat_pagina() {
	if ( ! current_user_can( 'manage_categories' ) ) {
		wp_die( 'Sem permissão.' );
	}

	$aplicar = isset( $_POST['isi_cat_aplicar'] ) && check_admin_referer( 'isi_cat_aplicar' );
	$r       = isi_cat_processar( $aplicar );
	?>
	<div class="wrap">
		<h1>Organizar categorias do blog</h1>
		<?php if ( $aplicar ) : ?>
			<div class="notice notice-success"><p><strong>Pronto!</strong> <?php echo esc_html( count( $r['artigos'] ) ); ?> artigos vinculados às novas categorias. Agora você pode desativar e excluir este plugin em <em>Plugins › Plugins instalados</em>.</p></div>
		<?php else : ?>
			<p>Esta é uma <strong>prévia</strong>: nada foi alterado ainda. Confira a lista e clique em <strong>Aplicar</strong> no final da página.</p>
			<p>Cada artigo <strong>ganha</strong> uma categoria nova; as categorias atuais (como "Blog") são mantidas. Os endereços dos artigos não mudam.</p>
		<?php endif; ?>

		<h2>Categorias</h2>
		<table class="widefat striped" style="max-width:900px">
			<thead><tr><th>Categoria</th><th>Descrição</th><th>Situação</th></tr></thead>
			<tbody>
			<?php foreach ( isi_cat_categorias() as $slug => $dados ) : ?>
				<tr><td><strong><?php echo esc_html( $dados['nome'] ); ?></strong></td><td><?php echo esc_html( $dados['descricao'] ); ?></td><td><?php echo esc_html( $r['categorias'][ $slug ] ); ?></td></tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<h2>Artigos (<?php echo esc_html( count( $r['artigos'] ) ); ?>)</h2>
		<?php if ( $r['faltando'] ) : ?>
			<div class="notice notice-warning inline"><p><?php echo esc_html( count( $r['faltando'] ) ); ?> artigo(s) da lista não foram encontrados e serão ignorados: <?php echo esc_html( implode( ', ', $r['faltando'] ) ); ?></p></div>
		<?php endif; ?>
		<table class="widefat striped">
			<thead><tr><th>Artigo</th><th>Categorias atuais</th><th>Nova categoria</th><th>Situação</th></tr></thead>
			<tbody>
			<?php foreach ( $r['artigos'] as $a ) : ?>
				<tr>
					<td><a href="<?php echo esc_url( $a['link'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $a['titulo'] ); ?></a></td>
					<td><?php echo esc_html( $a['atuais'] ); ?></td>
					<td><strong><?php echo esc_html( $a['nova'] ); ?></strong></td>
					<td><?php echo esc_html( $a['status'] ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<?php if ( ! $aplicar ) : ?>
			<form method="post" style="margin-top:24px">
				<?php wp_nonce_field( 'isi_cat_aplicar' ); ?>
				<p><strong>Antes de aplicar, faça um backup do site.</strong></p>
				<button type="submit" name="isi_cat_aplicar" value="1" class="button button-primary button-hero">Aplicar</button>
			</form>
		<?php endif; ?>
	</div>
	<?php
}
