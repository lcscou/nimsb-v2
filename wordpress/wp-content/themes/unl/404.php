<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package UNL
 */

get_header();
?>

	<main id="primary" class="site-main container-fluid">

		<section class="error-404 not-found container py-5">
			<div class="row align-items-center py-5">
				<div class="col-12 col-md-6">
					<header class="page-header row title-page py-3 section-title">
						<div class="col-12 col-md-6 text-left bg-white">
							<h1 class="title title-g text-dark my-3" style="font-weight: 900; line-height: 1.4;"><?php esc_html_e( 'Página não encontrada', 'unl' ); ?></h1>
						</div>
					</header><!-- .page-header -->
					<p><?php echo __('Pedimos desculpa, mas não conseguimos encontrar a página que procura.', 'unl'); ?></p>
					<p><?php echo __('Confirme novamente se o endereço que colocou está correto ou sugerimos que volte a Homepage:', 'unl'); ?></p>
					<a class="d-inline-flex align-item-center c-white bg-gradient-green mt-4 py-3 px-4 radius-25 text-decoration-none" style="color: #fff !important; " href="<?php echo home_url(); ?>" target="_blank">
						<img style="transform: rotate(-180deg);" src="<?php echo home_url(); ?>/wp-content/uploads/2023/11/white_arrow_btn.svg" alt="Go to Home">
						<span class="d-block ms-5"><?php echo __('Voltar à Homepage', 'unl'); ?></span>
					</a>
				</div>
				<div class="col-12 col-md-6">
					<div class="page-content px-5">
						<img src="<?php echo home_url(); ?>/wp-content/uploads/2024/01/404.svg" alt="404">
					</div><!-- .page-content -->
				</div>
			</div>

		</section><!-- .error-404 -->

	</main><!-- #main -->

<?php
get_footer();
