<?php
/**
 * Board & Committee page, based on the UGM AI CoE organisational structure.
 *
 * @package UGM_AI_CoE
 */

get_header();

$vice_rectors = array(
	'Vice Rector for Education and Teaching',
	'Vice Rector for Student Affairs, Community Service, and Alumni',
	'Vice Rector for Research, Business Development, and Collaboration',
	'Vice Rector for Human Resources and Finance',
	'Vice Rector for Planning, Assets, and Information Systems',
);

$deans = array(
	'Faculty of Pharmacy',
	'Faculty of Forestry',
	'Faculty of Biology',
	'Faculty of Mathematics and Natural Sciences',
	'Faculty of Philosophy',
	'Faculty of Agriculture',
	'Faculty of Animal Science',
	'Faculty of Psychology',
	'Faculty of Agricultural Technology',
	'Faculty of Economics and Business',
	'Faculty of Geography',
	'Faculty of Law',
	'Faculty of Engineering',
	'Faculty of Cultural Sciences',
	'Faculty of Dentistry',
	'Faculty of Social and Political Sciences',
	'Faculty of Medicine, Public Health and Nursing',
	'Faculty of Veterinary Medicine',
	'Vocational School',
	'Postgraduate School',
);

$research_leads = array(
	array(
		'role'  => 'Research Lead 1 · Health',
		'title' => 'eNose',
		'name'  => 'dr. Dian Kesumapramudya Nurputra',
		'cred'  => 'MSc, PhD, Sp.A',
	),
	array(
		'role'  => 'Research Lead 2 · Agriculture',
		'title' => 'Smart Agri',
		'name'  => 'Ir. Andri Prima Nugroho',
		'cred'  => 'STP., M.Sc., Ph.D., IPU., ASEAN Eng.',
	),
	array(
		'role'  => 'Research Lead 3 · Disaster',
		'title' => 'Tech4Disaster',
		'name'  => 'Dr. Nur Mohammad Farda',
		'cred'  => 'S.Si., M.Cs.',
	),
);

$members = array(
	array( 'name' => 'Dr. Mardhani Riasetiawan', 'cred' => 'SE Ak, MT' ),
	array( 'name' => 'Prof. Dr. Ir. Ferian Anggara', 'cred' => 'S.T., M.Eng., IPM.' ),
	array( 'name' => 'Dr. Muhammad Prasetya Kurniawan', 'cred' => 'STP., M.Sc.' ),
	array( 'name' => 'Moh. Adhib Ulil Absor', 'cred' => 'S.Si., M.Sc., Ph.D.' ),
	array( 'name' => 'Dr.techn. Guntur Budi Herwanto', 'cred' => 'S.Kom., M.Cs.' ),
	array( 'name' => 'Ir. Igi Ardiyanto', 'cred' => 'S.T., M.Eng.' ),
	array( 'name' => 'Dr.Eng. Ir. Sunu Wibirama', 'cred' => 'S.T., M.Eng., IPM.' ),
	array( 'name' => 'Dr. techn. Annisa Maulida Ningtyas', 'cred' => 'S.Kom., M.Eng.' ),
	array( 'name' => 'Danang Teguh Qoyyimi', 'cred' => 'M.Sc., Ph.D.' ),
	array( 'name' => 'Muhammad Fakhrurrifqi', 'cred' => 'S.Kom., M.Cs.' ),
	array( 'name' => 'dr. M. Lutfan Lazuardi', 'cred' => 'M.Kes., Ph.D.' ),
	array( 'name' => 'Rifki Afina Putri', 'cred' => 'S.T., M.S., Ph.D.' ),
	array( 'name' => 'Rizqiani Amalia Kusumasari', 'cred' => 'S.Si., M.Sc.' ),
);

$support = array(
	array(
		'role' => 'Networking and Collaboration',
		'name' => 'Tyas Ikhsan Himawan',
		'cred' => 'S.Si, M.Sc, Ph.D',
	),
	array(
		'role' => 'Operational & Support',
		'name' => 'Ratih Rachmatika',
		'cred' => 'S.T.',
	),
	array(
		'role' => 'Operational & Support',
		'name' => 'Muhammad Alif T',
		'cred' => 'M.Kom',
	),
);
?>
<section class="page-hero board-hero">
	<div class="wrap">
		<p class="kicker"><?php esc_html_e( 'Governance', 'ugm-ai-coe' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p><?php esc_html_e( 'Organisational structure of the UGM AI Center of Excellence.', 'ugm-ai-coe' ); ?></p>
	</div>
</section>

<section class="board-section">
	<div class="wrap board-layout">

		<section class="board-group" aria-labelledby="board-leadership">
			<header class="board-head">
				<span class="board-index" aria-hidden="true">01</span>
				<div>
					<p class="kicker"><?php esc_html_e( 'Leadership', 'ugm-ai-coe' ); ?></p>
					<h2 id="board-leadership"><?php esc_html_e( 'University leadership', 'ugm-ai-coe' ); ?></h2>
				</div>
			</header>
			<div class="board-leadership">
				<article class="board-rector">
					<p class="board-role"><?php esc_html_e( 'Rector', 'ugm-ai-coe' ); ?></p>
					<p><?php esc_html_e( 'Universitas Gadjah Mada', 'ugm-ai-coe' ); ?></p>
				</article>
				<ul class="board-vices">
					<?php foreach ( $vice_rectors as $vice_rector ) : ?>
						<li><span><?php echo esc_html( $vice_rector ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<section class="board-group" aria-labelledby="board-deans">
			<header class="board-head">
				<span class="board-index" aria-hidden="true">02</span>
				<div>
					<p class="kicker"><?php esc_html_e( 'Faculties & schools', 'ugm-ai-coe' ); ?></p>
					<h2 id="board-deans"><?php esc_html_e( 'Deans of Faculties & Schools', 'ugm-ai-coe' ); ?></h2>
				</div>
			</header>
			<ul class="board-deans">
				<?php foreach ( $deans as $dean ) : ?>
					<li><?php echo esc_html( $dean ); ?></li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="board-group" aria-labelledby="board-lead">
			<header class="board-head">
				<span class="board-index" aria-hidden="true">03</span>
				<div>
					<p class="kicker"><?php esc_html_e( 'Centre lead', 'ugm-ai-coe' ); ?></p>
					<h2 id="board-lead"><?php esc_html_e( 'Lead UGM AI Center of Excellence', 'ugm-ai-coe' ); ?></h2>
				</div>
			</header>
			<article class="board-lead-panel">
				<p class="board-role"><?php esc_html_e( 'Lead UGM AI Center of Excellence', 'ugm-ai-coe' ); ?></p>
				<h3>dr. Dian Kesumapramudya Nurputra</h3>
				<p class="board-cred">MSc, PhD, Sp.A</p>
			</article>
		</section>

		<section class="board-group" aria-labelledby="board-research">
			<header class="board-head">
				<span class="board-index" aria-hidden="true">04</span>
				<div>
					<p class="kicker"><?php esc_html_e( 'Research', 'ugm-ai-coe' ); ?></p>
					<h2 id="board-research"><?php esc_html_e( 'Research Flagship', 'ugm-ai-coe' ); ?></h2>
				</div>
			</header>
			<div class="board-research">
				<?php foreach ( $research_leads as $lead ) : ?>
					<article class="board-research-card">
						<p class="board-role"><?php echo esc_html( $lead['role'] ); ?></p>
						<h3><?php echo esc_html( $lead['title'] ); ?></h3>
						<p class="board-name"><?php echo esc_html( $lead['name'] ); ?></p>
						<p class="board-cred"><?php echo esc_html( $lead['cred'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="board-group" aria-labelledby="board-members">
			<header class="board-head">
				<span class="board-index" aria-hidden="true">05</span>
				<div>
					<p class="kicker"><?php esc_html_e( 'Members', 'ugm-ai-coe' ); ?></p>
					<h2 id="board-members"><?php esc_html_e( 'UGM AI Center of Excellence Members', 'ugm-ai-coe' ); ?></h2>
				</div>
			</header>
			<ul class="board-members">
				<?php foreach ( $members as $member ) : ?>
					<li>
						<strong><?php echo esc_html( $member['name'] ); ?></strong>
						<span><?php echo esc_html( $member['cred'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="board-group" aria-labelledby="board-support">
			<header class="board-head">
				<span class="board-index" aria-hidden="true">06</span>
				<div>
					<p class="kicker"><?php esc_html_e( 'Support', 'ugm-ai-coe' ); ?></p>
					<h2 id="board-support"><?php esc_html_e( 'Networking & Operational Support', 'ugm-ai-coe' ); ?></h2>
				</div>
			</header>
			<div class="board-support">
				<?php foreach ( $support as $person ) : ?>
					<article class="board-support-card">
						<p class="board-role"><?php echo esc_html( $person['role'] ); ?></p>
						<p class="board-name"><?php echo esc_html( $person['name'] ); ?></p>
						<p class="board-cred"><?php echo esc_html( $person['cred'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

	</div>
</section>
<?php
get_footer();
