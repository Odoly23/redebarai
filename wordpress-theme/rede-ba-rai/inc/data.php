<?php
/**
 * Konteúdu fiksu Rede ba Rai (Tetum). Edita iha ne'e se dadus muda.
 * Dadus ne'ebé muda beibeik (kontaktu, média sosiál, estatístika) iha
 * Aparénsia → Personaliza → Rede ba Rai.
 *
 * @package rede-ba-rai
 */

defined( 'ABSPATH' ) || exit;

function rbr_data( $key ) {
	static $data = null;
	if ( null === $data ) {
		$data = array(
			'slogans'        => array( 'Rai mak moris', 'Rai mak família', 'Rai mak kultura', 'Rai mak identidade', 'Rai mak nasaun', 'Rai mak dignidade' ),
			'municipalities' => array( 'Aileu', 'Ainaru', 'Baukau', 'Bobonaru', 'Kovalima', 'Díli', 'Ermera', 'Lautein', 'Likisá', 'Manatutu', 'Manufahi', 'Oé-Kusi Ambenu', 'Vikeke' ),
			'values'         => array(
				array( 'Igualidade', 'Ema hotu, feto no mane, iha direitu hanesan ba rai.' ),
				array( 'Justisa sosiál no ekonómika', "Rai la'ós de'it ba sira ne'ebé iha kbiit no osan." ),
				array( 'Solidariedade', 'Ami la husik komunidade afetadu mesak.' ),
				array( 'Umanidade', 'Ema-nia moris no dignidade mak uluk liu.' ),
				array( 'Kolektividade', 'Desizaun foti hamutuk liuhusi rede.' ),
				array( 'Ekolojia justu no sustentavel', 'Rai tenke moris ba jerasaun aban-bainrua.' ),
				array( "Governasaun di'ak", 'Instituisaun Estadu tenke serbí povu.' ),
				array( 'Transparénsia no akuntabilidade', 'Ami fó konta ba membru no komunidade.' ),
				array( "Preserva matenek lokál no tane a'as kultura Timor", 'Lisan, uma lulik no rai kultura mak ita-nia hun.' ),
			),
			'programs'       => array(
				array(
					'id'        => 'kazu',
					'icon'      => 'bi-house-exclamation',
					'title'     => 'Akompañamentu Kazu Rai no Hela Fatin',
					'summary'   => "Akompaña komunidade ne'ebé hasoru despeju, disputa rai no projetu ne'ebé afeta sira-nia hela fatin — husi rejistu kazu, vizita ba fatin, to'o mediasaun no apoiu legál.",
					'lead'      => 'Domingos de Andrade',
					'team'      => array( 'HAK', 'Liberta', 'Fundasaun Haburas', 'Belun', 'Unaer', 'MDI', 'KSI', 'Tahan' ),
				),
				array(
					'id'        => 'lei',
					'icon'      => 'bi-bank',
					'title'     => 'Monitorizasaun ba Lei no Polítika',
					'summary'   => 'Analiza no monitoriza lei rai, polítika uma no orsamentu Estadu; prepara submisaun ba Parlamentu Nasionál no Governu atu lei sira proteje ema kiak no vulneravel.',
					'lead'      => 'Julio da Silva',
					'team'      => array( "La'o Hamutuk", 'Ass. HAK', 'KSI', 'Unaer', 'Jurista Advokasia', 'Liberta', 'JSMP', 'Oxfam', 'Tahan' ),
				),
				array(
					'id'        => 'edukasaun',
					'icon'      => 'bi-people',
					'title'     => 'Edukasaun Legál no Mobilizasaun Komunidade',
					'summary'   => 'Halo edukasaun kona-ba direitu ba rai iha suku no aldeia, hametin grupu komunidade, no apoia feto atu hatene no defende sira-nia direitu ba rai.',
					'lead'      => 'Hortencio Pedro Vieira',
					'team'      => array( 'KSI', 'Unaer', 'MDI', 'FTM', 'Fundasaun Haburas', 'Ass. HAK', 'Oxfam', 'Tahan' ),
				),
			),
			'membership'     => array(
				array( 'permanente', 'bi-shield-check', 'Membru Permanente', "Organizasaun sosiedade sivíl ne'ebé iha direitu tomak atu vota no foti desizaun iha Asembleia, no selu kuota tinan-tinan." ),
				array( 'asosiadu', 'bi-diagram-3', 'Membru Asosiadu', "Parseiru, doadór no rede apoiu ne'ebé servisu hamutuk ho Rede ba Rai maibé la iha direitu vota." ),
				array( 'individu', 'bi-person-check', 'Membru Individu', "Peritu no ativista independente ne'ebé la reprezenta organizasaun membru ida ona, atu la iha duplikasaun." ),
			),
			'tau_matan'      => array(
				array( 'Integridade rede', 'Haree katak sekretariadu no membru sira halo tuir Estatutu no prinsípiu Rede ba Rai.' ),
				array( 'Finansa', 'Verifika relatóriu finanseiru no uza osan rede nian ho transparénsia.' ),
				array( 'Tranzisaun sekretariadu', 'Akompaña prosesu muda koordenadór no ekipa sekretariadu atu servisu la para.' ),
			),
			'secretariat'    => array(
				array( 'Hortencio Pedro Vieira', 'Koordenadór Nasionál', 'National Coordinator', '77811481', 'vieiraloivacho@gmail.com' ),
				array( 'Julio da Silva', 'Koordenadór Legál', 'Legal Coordinator', '', '' ),
				array( 'Domingos de Andrade', 'Koordenadór Kazu', 'Case Coordinator', '77542969', 'ameuredebarai@gmail.com' ),
				array( 'Estalita Natalia Olo', 'Koordenadora Admin no Finansa', 'Coordinator of Admin & Finance', '', '' ),
				array( 'Alvir Reynato B. de O.', 'Ofisiál Média', 'Media Officer', '77716158', 'Alvir.oliveira97@gmail.com' ),
			),
			'known_members'  => array( 'Asosiasaun HAK', 'Belun', 'FTM', 'Fundasaun Haburas', 'JSMP', 'Jurista Advokasia', 'KSI', "La'o Hamutuk", 'Liberta', 'MDI', 'Oxfam', 'Tahan', 'Unaer' ),
			'land_law'       => array(
				'number'   => 'Lei N.º 13/2017',
				'date'     => '5 Juñu 2017',
				'title_tet' => 'Rejime Espesiál ba Definisaun Titularidade Bein Imovel',
				'title_pt' => 'Regime Especial para a Definição da Titularidade dos Bens Imóveis',
				'url'      => 'https://www.mj.gov.tl/jornal/public/docs/2017/traducao/TRADUSAUN_REJIME_ESPESIAL_BA_DEFINISAUN_TITULARIDADE_BEIN_IMOVEL_Lei_NO_13_2017_2.pdf',
			),
			'external_links' => array(
				array( 'Governu Timor-Leste', 'https://timor-leste.gov.tl/' ),
				array( 'Prezidénsia RDTL', 'https://presidenciarepublica.tl/' ),
				array( 'Jornal da República', 'https://www.jornal.gov.tl/' ),
				array( 'Fundasaun Haburas', 'https://haburas.org/' ),
			),
			// Área servisu (kartaun ho foto iha seksaun "Programa"). 'q' = liafuan buska ba post relasionadu.
			'program_areas'  => array(
				array( 'bi-megaphone', 'Disemina Lei Rai iha Suku', 'Workshop, radiu no treinamentu mediasaun ne\'ebé lori Lei N.º 13/2017 ba komunidade ne\'ebé hetan impaktu boot liu.', 'treinamentu' ),
				array( 'bi-gender-female', 'Direitu Feto ba Rai', 'Promove títulu hamutuk, direitu ba heransa no lideransa feto iha desizaun kona-ba rai.', 'feto' ),
				array( 'bi-house-exclamation', 'Monitoriza Despeju', 'Dokumenta kazu, apoia família afetadu no ezije prosesu justu, konsulta no kompensasaun.', 'despeju' ),
				array( 'bi-map', 'Monitoriza Sistema Kadastru Nasionál', 'Akompaña rejistu rai atu levantamentu kadastrál transparente, asesivel no la husik ema kiak.', 'kadastru' ),
				array( 'bi-bar-chart-line', 'Peskiza no Polítika', 'Estudu no info sheet ho evidénsia ba deputadu, média no parseiru sira.', 'peskiza' ),
			),
			'focus_labels'   => array(
				'kazu'        => array( 'focus_kazu', 'Kazu', 'is-earth' ),
				'lei'         => array( 'focus_lei', 'Lei & polítika', 'is-green' ),
				'edukasaun'   => array( 'focus_edu', 'Edukasaun', 'is-ochre' ),
				'feto'        => array( 'focus_feto', 'Feto', 'is-rose' ),
				'agrikultura' => array( 'focus_agri', 'Agrikultura', 'is-brown' ),
				'ambiente'    => array( 'focus_env', 'Ambiente', 'is-teal' ),
			),
			'case_types'     => array(
				'despeju' => 'Despeju / hasai husi uma',
				'disputa' => 'Disputa rai',
				'lisan'   => 'Rai lisan / kultura',
				'projetu' => 'Projetu dezenvolvimentu afeta rai',
				'seluk'   => 'Seluk',
			),
		);
	}
	return isset( $data[ $key ] ) ? $data[ $key ] : array();
}

/**
 * Lista membru husi ekipa servisu (fallback bainhira seidauk iha "Membru" iha admin).
 */
function rbr_known_members() {
	$alias = array( 'HAK' => 'Asosiasaun HAK', 'Ass. HAK' => 'Asosiasaun HAK' );
	$focus = array();
	foreach ( rbr_data( 'programs' ) as $p ) {
		foreach ( $p['team'] as $org ) {
			$name = isset( $alias[ $org ] ) ? $alias[ $org ] : $org;
			$focus[ $name ][ $p['id'] ] = true;
		}
	}
	$out = array();
	foreach ( rbr_data( 'known_members' ) as $name ) {
		$out[] = array(
			'name'  => $name,
			'kind'  => '',
			'muni'  => '',
			'focus' => isset( $focus[ $name ] ) ? array_keys( $focus[ $name ] ) : array(),
			'url'   => '',
			'logo'  => '',
			'short' => '',
		);
	}
	return $out;
}
