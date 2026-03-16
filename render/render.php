<?php
/**
 * Render template for the Vedarr Construction Cost Calculator block.
 *
 * @var array $data           Pre-calculated tier data.
 * @var string $calculator_id Unique ID for the data object.
 * @var bool $is_restricted   Whether the user is restricted (subscriber or guest).
 * @var string $upgrade_url   URL to the premium subscription checkout.
 * @var string $login_url     URL to the login page.
 * @var bool $is_logged_in    Whether the user is currently logged in.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Default initial tier is Standard
$initial_tier = 'standard';
?>

<div class="vedarr-ccc" data-calculator="<?php echo esc_attr( $calculator_id ); ?>">
	<?php if ( $is_manual_area ) : ?>
		<div class="vedarr-ccc__manual-area">
			<label>Enter your home area here</label>
			<input type="number" class="vedarr-ccc__area-input" min="0" placeholder="Area" value="<?php echo esc_attr( $area ); ?>">
		</div>
	<?php endif; ?>
	<div class="vedarr-ccc__tabs" role="tablist">
		<button class="vedarr-ccc__tab <?php echo ( $initial_tier === 'basic' ) ? 'is-active' : ''; ?>" data-tier="basic" role="tab" aria-selected="<?php echo ( $initial_tier === 'basic' ) ? 'true' : 'false'; ?>" aria-pressed="<?php echo ( $initial_tier === 'basic' ) ? 'true' : 'false'; ?>" aria-controls="panel-basic">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 328.94 308.35">
				<path d="M134.37,308.35H44.35v-3.45c0-44.89-.02-89.77.09-134.66,0-1.75.8-3.97,2.01-5.18,38.55-38.72,77.19-77.34,115.82-115.98.6-.6,1.26-1.16,2.08-1.91,1,.91,1.93,1.69,2.79,2.55,38.19,38.19,76.37,76.4,114.61,114.53,1.93,1.92,2.72,3.79,2.71,6.52-.08,44.51-.06,89.02-.06,133.53v3.97h-90.01c0-1.49,0-2.94,0-4.4,0-32.38.07-64.77-.04-97.15-.06-16.94-13.29-30.17-29.86-30.22-16.74-.05-30.04,13.26-30.08,30.37-.09,32.26-.03,64.52-.03,96.77,0,1.48,0,2.96,0,4.7Z"/>
				<path d="M15.28,180.25c-5.72-5.92-10.63-11.01-15.28-15.83C54.65,109.76,109.66,54.75,164.4,0c54.72,54.73,109.73,109.75,164.54,164.57-4.73,4.74-9.72,9.73-15.57,15.58-.67-1.02-1.31-2.45-2.35-3.49-46.63-46.7-93.3-93.37-139.97-140.04-5.65-5.65-7.69-5.67-13.27-.08-46.66,46.67-93.33,93.34-139.97,140.04-1.04,1.04-1.71,2.45-2.54,3.67Z"/>
				<path d="M146.37,308.29c0-13.31,0-26.29,0-39.27,0-20.86-.06-41.71.04-62.57.04-9.42,7.21-17.09,16.34-17.9,9.22-.81,17.44,5.41,19.3,14.67.24,1.21.32,2.48.32,3.72.02,32.97.01,65.94.01,98.91,0,.73-.06,1.46-.11,2.43h-35.89Z"/>
			</svg>
			<span>Basic</span>
		</button>
		<button class="vedarr-ccc__tab <?php echo ( $initial_tier === 'standard' ) ? 'is-active' : ''; ?>" data-tier="standard" role="tab" aria-selected="<?php echo ( $initial_tier === 'standard' ) ? 'true' : 'false'; ?>" aria-pressed="<?php echo ( $initial_tier === 'standard' ) ? 'true' : 'false'; ?>" aria-controls="panel-standard">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 336.07 323.94">
				<path d="M168.06,61.31c12.6,9.15,25.12,18.24,37.64,27.33,28.49,20.72,57,41.42,85.42,62.24,1.37,1,2.77,3.06,2.78,4.64.14,55.37.12,110.73.11,166.1,0,.6-.07,1.21-.12,2.03h-23.88v-4.54c0-43.49,0-86.99,0-130.48,0-7.12-1.68-8.78-8.85-8.78-26.25,0-52.5,0-78.75,0-6.64,0-8.42,1.79-8.42,8.44,0,43.49,0,86.99,0,130.48v4.79H42.12c-.05-1.07-.16-2.27-.16-3.46,0-54.62,0-109.23-.04-163.85,0-2.12.34-3.64,2.27-5.04,40.57-29.4,81.07-58.88,121.59-88.34.69-.51,1.41-.98,2.28-1.57ZM65.96,227.49c0,13.5-.01,27,0,40.5,0,5.88,1.99,7.87,7.87,7.87,22.75.01,45.51.01,68.26,0,5.87,0,7.87-2,7.88-7.88.01-26.75.01-53.5,0-80.26,0-5.88-2-7.86-7.88-7.87-22.75-.01-45.51-.01-68.26,0-5.89,0-7.86,1.98-7.87,7.87-.02,13.25,0,26.5,0,39.75Z"/>
				<path d="M186.25,192.03h71.57v131.55h-71.57v-131.55ZM209.97,252.03c.1-3.2-2.49-6-5.71-6.15-3.2-.15-6.04,2.41-6.23,5.62-.2,3.36,2.52,6.29,5.89,6.33,3.21.04,5.96-2.59,6.06-5.81Z"/>
				<path d="M36.01,142.37c-4.58-3.43-9.05-6.78-13.95-10.45C70.86,96.25,119.34,60.83,168.01,25.27c48.57,35.49,97.05,70.92,145.95,106.64-4.85,3.64-9.3,6.98-13.96,10.47-11.48-8.35-22.88-16.63-34.28-24.92-30.62-22.27-61.23-44.54-91.85-66.8-5.37-3.9-6.35-3.89-11.9.14-40.02,29.1-80.03,58.2-120.05,87.31-1.9,1.39-3.82,2.76-5.9,4.25Z"/>
				<path d="M263.74,80.32c-11.79-8.6-23.19-16.89-34.54-25.23-.59-.44-1.14-1.39-1.14-2.11-.08-9.59-.05-19.18-.05-28.95h35.73v56.3Z"/>
				<path d="M306.2,323.88v-47.82c8.08.39,13.11,6.98,11.36,14.65-1.45,6.37.44,8.87,6.93,9.18,6.22.3,11.21,5.11,11.56,11.15.36,6.32-4.05,12.08-10.29,12.65-4.96.45-9.99.16-14.99.19-1.47,0-2.94,0-4.57,0Z"/>
				<path d="M29.73,323.82c-6.46,0-12.69.26-18.88-.07-6.2-.33-11.02-6.05-10.84-12.19.18-6.19,5.21-11.31,11.46-11.66,6.51-.37,8.39-2.83,6.95-9.14-1.75-7.67,3.14-14.16,11.31-14.73v47.79Z"/>
				<path d="M222.26,0h47.55v11.55h-47.55V0Z"/>
				<path d="M209.97,252.03c-.1,3.22-2.84,5.85-6.06,5.81-3.36-.04-6.09-2.97-5.89-6.33.2-3.21,3.04-5.77,6.23-5.62,3.22.15,5.82,2.94,5.71,6.15Z"/>
				<path d="M78.26,192h23.49v29.67h-23.49v-29.67Z"/>
				<path d="M137.71,221.69h-23.54v-29.54h23.54v29.54Z"/>
				<path d="M78.14,263.61v-29.56h23.54v29.56h-23.54Z"/>
				<path d="M137.77,263.69h-23.52v-29.58h23.52v29.58Z"/>
			</svg>
			<span>Standard</span>
		</button>
		<button class="vedarr-ccc__tab <?php echo ( $initial_tier === 'luxury' ) ? 'is-active' : ''; ?>" data-tier="luxury" role="tab" aria-selected="<?php echo ( $initial_tier === 'luxury' ) ? 'true' : 'false'; ?>" aria-pressed="<?php echo ( $initial_tier === 'luxury' ) ? 'true' : 'false'; ?>" aria-controls="panel-luxury">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 361.38 344.94">
				<path d="M35.5,344.94V97.91c-9.84,3.27-19.14,6.36-28.83,9.57-2.22-6.62-4.39-13.05-6.67-19.86C87.21,58.41,174.14,29.29,261.57,0c2.2,6.51,4.36,12.93,6.68,19.83-6.49,2.2-12.6,4.65-18.92,6.28-4.33,1.11-5.43,3.11-5.4,7.47.19,38.88.11,77.75.11,116.63v5.09h-24.07v-67.28h-49.78v67.56c-5.1,0-9.7-.01-14.29,0-9.73.03-13.44,3.69-13.44,13.31,0,57.13,0,114.26,0,171.39,0,1.47,0,2.95,0,4.66H35.5ZM72.66,297.8h49.28v-167.22h-49.28v167.22Z"/>
				<path d="M153.24,166.4h208.13v178.5h-33.17v-115.33h-70.75v115.29h-104.21v-178.46ZM181.5,247.5h44.15v-44.15h-44.15v44.15Z"/>
			</svg>
			<span>Luxury</span>
		</button>
	</div>

	<div class="vedarr-ccc__content-wrapper">
		<div class="vedarr-ccc__content <?php echo $is_restricted ? 'is-blurred' : ''; ?>">
			<div class="vedarr-ccc__table" id="vedarr-table-<?php echo esc_attr( $calculator_id ); ?>">
				<div class="vedarr-ccc__header">
					<span class="vedarr-ccc__header-label">Item</span>
					<span class="vedarr-ccc__header-value">Cost</span>
				</div>
				<?php 
				$tier_to_render = $initial_tier;
				foreach ( $data[$tier_to_render]['items'] as $item ) : ?>
					<div class="vedarr-ccc__row">
						<span class="vedarr-ccc__label"><?php echo esc_html( $item['label'] ); ?></span>
						<span class="vedarr-ccc__value"><?php echo wp_kses_post( $item['formatted'] ); ?></span>
					</div>
				<?php endforeach; ?>
				
				<div class="vedarr-ccc__total">
					<span class="vedarr-ccc__label">TOTAL</span>
					<span class="vedarr-ccc__value"><?php echo wp_kses_post( $data[$tier_to_render]['formatted_total'] ); ?></span>
				</div>
			</div>
		</div>

		<?php if ( $is_restricted ) : ?>
			<div class="vedarr-ccc__overlay" style="display: flex;">
				<div class="vedarr-ccc__message">
					<p>To view this login to your premium account or upgrade your account to premium.</p>
					<div class="vedarr-ccc__actions">
						<?php if ( ! $is_logged_in ) : ?>
							<a href="<?php echo esc_url( $login_url ); ?>" class="vedarr-ccc__button">Login</a>
						<?php endif; ?>
						<a href="<?php echo esc_url( $upgrade_url ); ?>" class="vedarr-ccc__button vedarr-ccc__button--primary">Upgrade</a>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>
