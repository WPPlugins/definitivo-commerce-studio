<?php
/**
 * Server-side rendering for the Countdown block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use DateTimeImmutable;
use WPDef\CommerceStudio\Design\Backdrop;
use WPDef\CommerceStudio\Design\BlockWidth;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\Design\Spacing;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\Icons;
use WPDef\CommerceStudio\ProductSource;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/countdown: the time that is left until an offer ends.
 *
 * What it counts to is one of four things: a date, the end of the sale of a
 * product, as the store scheduled it, a time of the day that repeats, or a
 * time counted for each visitor from the first visit. The time is drawn in
 * boxes, flip cards, rings, plain numbers or a bar, with a label, a title, a
 * text and a button around it, or alone, as a piece of another section.
 *
 * The page may come from a cache, so the server only says when the count
 * ends: the script of the block does the counting, by the clock of the
 * visitor. The numbers the server writes are the ones of the moment it drew
 * the page, so nothing moves when the script starts. Without a script, the
 * block says in words when the offer ends.
 */
final class Countdown {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/countdown';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-countdown';

	/**
	 * What the block counts to, the default first.
	 */
	const MODES = array( 'date', 'sale', 'recurring', 'visitor' );

	/**
	 * The units of the count, from the largest: the seconds each one has.
	 */
	const UNITS = array(
		'days'    => DAY_IN_SECONDS,
		'hours'   => HOUR_IN_SECONDS,
		'minutes' => MINUTE_IN_SECONDS,
		'seconds' => 1,
	);

	/**
	 * The elements that may have a font of their own: the name their class
	 * has by the attribute that keeps the slug of the font.
	 */
	const FONTS = array(
		'titleFont'     => 'title',
		'labelFont'     => 'label',
		'numberFont'    => 'number',
		'unitLabelFont' => 'unit-label',
		'buttonFont'    => 'button',
	);

	/**
	 * Allowed values for the enumerated design attributes, default first.
	 */
	const DESIGN_CHOICES = array(
		'layoutName'     => array( 'boxes', 'cards', 'rings', 'plain', 'bar' ),
		'timerPlace'     => array( 'below', 'side' ),
		'unitLabelPlace' => array( 'below', 'above' ),
		'separator'      => array( 'none', 'colon', 'dot', 'line' ),
		'ringWidth'      => array( 'regular', 'thin', 'thick' ),
		'labelStyle'     => array( 'pill', 'plain' ),
		'titleWeight'    => array( '', '400', '500', '600', '700', '800', '900' ),
		'numberWeight'   => array( '', '400', '500', '600', '700', '800', '900' ),
		'onEnd'          => array( 'message', 'hide', 'zeros', 'redirect' ),
		'visitorRestart' => array( 'never', 'visit' ),
	);

	/**
	 * What is off unless the block turns it on.
	 */
	const SWITCHES_OFF = array( 'timerOnly', 'titleUppercase', 'unitShadow' );

	/**
	 * What is on unless the block turns it off.
	 */
	const SWITCHES_ON = array( 'showDays', 'showHours', 'showMinutes', 'showSeconds', 'showUnitLabels', 'leadingZeros', 'showTitle', 'showDescription', 'showButton' );

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: the name its class has. Every one is born in the middle.
	 */
	const ALIGNS = array(
		'labelAlign'       => 'label',
		'titleAlign'       => 'title',
		'descriptionAlign' => 'description',
		'timerAlign'       => 'timer',
		'buttonAlign'      => 'actions',
	);

	const ALIGN_CHOICES = array( 'center', 'start', 'end' );

	/**
	 * Sizes: attribute => [ CSS variable, preset type ]. Empty keeps what the
	 * block, or the theme, gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-countdown-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-countdown-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-countdown-description-size', 'font-size' ),
		'numberSize'      => array( '--wpdefcs-countdown-number-size', 'font-size' ),
		'unitLabelSize'   => array( '--wpdefcs-countdown-unit-label-size', 'font-size' ),
		'messageSize'     => array( '--wpdefcs-countdown-message-size', 'font-size' ),
		'buttonSize'      => array( '--wpdefcs-countdown-button-size', 'font-size' ),
		'unitGap'         => array( '--wpdefcs-countdown-gap', 'spacing' ),
		'unitPadding'     => array( '--wpdefcs-countdown-unit-padding', 'spacing' ),
		'labelRadius'     => array( '--wpdefcs-countdown-label-radius', 'border-radius' ),
		'unitRadius'      => array( '--wpdefcs-countdown-unit-radius', 'border-radius' ),
		'buttonRadius'    => array( '--wpdefcs-countdown-button-radius', 'border-radius' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme, or the scheme.
	 */
	const COLORS = array(
		'accentColor'           => '--wpdefcs-countdown-accent',
		'surfaceColor'          => '--wpdefcs-countdown-surface',
		'inkColor'              => '--wpdefcs-countdown-ink',
		// The colors of each element, which win over the three above.
		'labelColor'            => '--wpdefcs-countdown-label-color',
		'labelBackgroundColor'  => '--wpdefcs-countdown-label-bg',
		'titleColor'            => '--wpdefcs-countdown-title-color',
		'highlightColor'        => '--wpdefcs-countdown-highlight-color',
		'descriptionColor'      => '--wpdefcs-countdown-description-color',
		'numberColor'           => '--wpdefcs-countdown-number-color',
		'unitBackgroundColor'   => '--wpdefcs-countdown-unit-bg',
		'unitBorderColor'       => '--wpdefcs-countdown-unit-border',
		'unitLabelColor'        => '--wpdefcs-countdown-unit-label-color',
		'separatorColor'        => '--wpdefcs-countdown-separator-color',
		'trackColor'            => '--wpdefcs-countdown-track',
		'progressColor'         => '--wpdefcs-countdown-progress-color',
		'urgentColor'           => '--wpdefcs-countdown-urgent',
		'messageColor'          => '--wpdefcs-countdown-message-color',
		'buttonTextColor'       => '--wpdefcs-countdown-button-color',
		'buttonBackgroundColor' => '--wpdefcs-countdown-button-bg',
	);

	/**
	 * Longest text of each short element, in characters. The title and the
	 * text are not cut.
	 */
	const MAX_SHORT_TEXT = 120;

	/**
	 * The time counted for each visitor, in minutes: the default, the least
	 * and the most (thirty days).
	 */
	const VISITOR_MINUTES = array( 15, 1, 43200 );

	/**
	 * How many of the next ends of a time that repeats the page carries: a
	 * page kept in a cache counts to the right one for that long.
	 */
	const RECURRING_ENDS = 30;

	/**
	 * The days the bar and the ring of the days are full with, when the count
	 * has no beginning of its own: the default, the least and the most.
	 */
	const SPAN_DAYS = array( 7, 1, 365 );

	/**
	 * Render the block.
	 *
	 * @param array     $attributes Block attributes.
	 * @param bool|null $is_preview Whether it is drawn for the editor; null asks.
	 * @param int|null  $now        The moment it is drawn, as a timestamp; null is now.
	 * @return string
	 */
	public static function render( array $attributes, ?bool $is_preview = null, ?int $now = null ): string {
		$is_preview = $is_preview ?? EditorPreview::is_active();
		$now        = $now ?? time();
		$design     = self::get_design( $attributes );
		$count      = self::get_count( $attributes, $now );

		if ( '' !== $count['notice'] ) {
			return $is_preview ? self::render_notice( $count['notice'] ) : '';
		}

		$left     = max( 0, $count['end'] - $now );
		$is_ended = 'visitor' !== $count['mode'] && $left < 1;
		$on_end   = self::get_on_end( $attributes, $design, $count['mode'] );

		// An offer that ended and is to be hidden is not on the page at all.
		if ( $is_ended && 'hide' === $on_end['action'] ) {
			return $is_preview ? self::render_notice( __( 'This countdown has ended: on the site, the block is hidden.', 'definitivo-commerce-studio' ) ) : '';
		}

		$units  = self::get_units( $design );
		$timer  = self::render_timer( $attributes, $design, $count, $units, $on_end, $left, $is_ended, $is_preview );
		$header = $design['timerOnly'] ? '' : self::render_header( $attributes, $design );
		$button = $design['timerOnly'] || ! $design['showButton'] ? '' : self::render_button( $attributes );

		return sprintf(
			'<%7$s %1$s><div class="%2$s__panel">%6$s<div class="%2$s__shell"><div class="%2$s__grid">%3$s%4$s%5$s</div></div></div></%7$s>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, '' !== $header || '' !== $button, $is_ended, $on_end['action'] ),
					'style' => self::get_wrapper_style( $design, self::get_longest_word( $attributes ) ),
				)
			),
			self::ROOT,
			$header,
			$timer,
			$button,
			$design['timerOnly'] ? '' : Backdrop::render( $attributes, self::ROOT ),
			$design['timerOnly'] ? 'div' : 'section'
		);
	}

	/**
	 * Normalize the design attributes against their allowed values.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	public static function get_design( array $attributes ): array {
		$design = array_merge(
			Design::choices( $attributes, self::DESIGN_CHOICES ),
			Design::switches( $attributes, self::SWITCHES_ON, true ),
			Design::switches( $attributes, self::SWITCHES_OFF, false ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		foreach ( array_keys( self::ALIGNS ) as $name ) {
			$value           = $attributes[ $name ] ?? self::ALIGN_CHOICES[0];
			$design[ $name ] = in_array( $value, self::ALIGN_CHOICES, true ) ? $value : self::ALIGN_CHOICES[0];
		}

		$design['fonts']        = Fonts::get( $attributes, self::FONTS );
		$design['colorScheme']  = Scheme::get( $attributes );
		$design['backdrop']     = $design['timerOnly'] ? array() : Backdrop::get_variables( $attributes );
		$design['spacing']      = Spacing::get_variables( $attributes, self::ROOT );
		$design['hasBackdrop']  = ! $design['timerOnly'] && Backdrop::get_image_id( $attributes ) > 0;
		$design['blockWidth']   = BlockWidth::get_block_width( $attributes['blockWidth'] ?? '' );
		$design['contentWidth'] = BlockWidth::get_content_width( $attributes['contentWidth'] ?? '' );
		$design['blockRadius']  = BlockWidth::get_radius( $attributes['blockRadius'] ?? '' );

		// The full width is square until its owner chooses a corner.
		if ( 0 === $design['blockWidth'] ) {
			$design['blockRadius'] = BlockWidth::get_full_radius( $attributes['blockRadius'] ?? '' );
		}

		// A count with no unit to show would be nothing: the minutes stay.
		if ( ! $design['showDays'] && ! $design['showHours'] && ! $design['showMinutes'] && ! $design['showSeconds'] ) {
			$design['showMinutes'] = true;
		}

		return $design;
	}

	/**
	 * The units the block shows, from the largest.
	 *
	 * @param array $design Normalized design attributes.
	 * @return string[]
	 */
	public static function get_units( array $design ): array {
		return array_values(
			array_filter(
				array_keys( self::UNITS ),
				static function ( string $unit ) use ( $design ): bool {
					return ! empty( $design[ 'show' . ucfirst( $unit ) ] );
				}
			)
		);
	}

	/**
	 * What the block counts to.
	 *
	 * @param array $attributes Block attributes.
	 * @param int   $now        The moment the page is drawn, as a timestamp.
	 * @return array{mode: string, end: int, span: int, notice: string, ends: int[], minutes: int, product: int}
	 *         The end as a timestamp, how long the whole count is, in seconds
	 *         (what the bar and the ring of the days are full with), and what
	 *         to tell the editor when there is nothing to count.
	 */
	public static function get_count( array $attributes, int $now ): array {
		$mode  = in_array( $attributes['mode'] ?? '', self::MODES, true ) ? $attributes['mode'] : self::MODES[0];
		$span  = Design::number( $attributes['spanDays'] ?? null, self::SPAN_DAYS[0], self::SPAN_DAYS[1], self::SPAN_DAYS[2] ) * DAY_IN_SECONDS;
		$count = array(
			'mode'    => $mode,
			'end'     => 0,
			'span'    => $span,
			'notice'  => '',
			'ends'    => array(),
			'minutes' => 0,
			'product' => 0,
		);

		if ( 'visitor' === $mode ) {
			$count['minutes'] = Design::number( $attributes['visitorMinutes'] ?? null, self::VISITOR_MINUTES[0], self::VISITOR_MINUTES[1], self::VISITOR_MINUTES[2] );
			$count['span']    = $count['minutes'] * MINUTE_IN_SECONDS;
			$count['end']     = $now + $count['span'];

			return $count;
		}

		if ( 'recurring' === $mode ) {
			$times = self::get_recurring_ends( $attributes, $now );

			if ( ! $times['ends'] ) {
				$count['notice'] = __( 'Choose at least one day of the week for this countdown, in the settings sidebar.', 'definitivo-commerce-studio' );

				return $count;
			}

			$count['ends'] = $times['ends'];
			$count['end']  = $times['ends'][0];
			$count['span'] = max( MINUTE_IN_SECONDS, $times['ends'][0] - $times['previous'] );

			return $count;
		}

		if ( 'sale' === $mode ) {
			$product = ProductSource::get_product( $attributes );

			if ( null === $product ) {
				$count['notice'] = ProductSource::get_notice( $attributes, '' );

				return $count;
			}

			$sale = ProductHero::get_sale_end( $product );

			if ( ! $sale['end'] ) {
				$count['notice'] = self::get_sale_notice( $sale['reason'] );

				return $count;
			}

			$from             = $product->get_date_on_sale_from();
			$count['end']     = (int) $sale['end'];
			$count['product'] = $product->get_id();

			if ( $from && $from->getTimestamp() < $count['end'] ) {
				$count['span'] = $count['end'] - $from->getTimestamp();
			}

			return $count;
		}

		$count['end'] = self::get_date_end( $attributes['endDate'] ?? '' );

		if ( ! $count['end'] ) {
			$count['notice'] = __( 'Choose the date and the time this countdown ends at, in the settings sidebar.', 'definitivo-commerce-studio' );
		}

		return $count;
	}

	/**
	 * A date written in the block, in the time of the site, as a timestamp.
	 *
	 * @param mixed $value "2026-11-30T23:59", with or without seconds.
	 * @return int 0 for what is not a date.
	 */
	public static function get_date_end( $value ): int {
		if ( ! is_string( $value ) || ! preg_match( '/^(\d{4}-\d{2}-\d{2})[T ](\d{2}:\d{2})(?::\d{2})?$/', trim( $value ), $found ) ) {
			return 0;
		}

		$date = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', $found[1] . ' ' . $found[2], wp_timezone() );

		return $date && $date->format( 'Y-m-d H:i' ) === $found[1] . ' ' . $found[2] ? $date->getTimestamp() : 0;
	}

	/**
	 * The time of the day a count that repeats ends at, and its days.
	 *
	 * @param array $attributes Block attributes.
	 * @return array{hour: int, minute: int, days: int[]} The days are the ones of the week, Sunday being 0.
	 */
	public static function get_recurring( array $attributes ): array {
		$time = is_string( $attributes['recurTime'] ?? null ) && preg_match( '/^([01]\d|2[0-3]):([0-5]\d)$/', $attributes['recurTime'], $found )
			? array( (int) $found[1], (int) $found[2] )
			: array( 16, 0 );
		$days = array();

		foreach ( (array) ( $attributes['recurDays'] ?? range( 0, 6 ) ) as $day ) {
			if ( is_numeric( $day ) && (int) $day >= 0 && (int) $day <= 6 ) {
				$days[] = (int) $day;
			}
		}

		$days = array_values( array_unique( $days ) );
		sort( $days );

		return array(
			'hour'   => $time[0],
			'minute' => $time[1],
			'days'   => $days,
		);
	}

	/**
	 * The next ends of a count that repeats, and the last one before them, in
	 * the time of the site: the days are whole days there, whatever the clock
	 * does in between.
	 *
	 * @param array $attributes Block attributes.
	 * @param int   $now        The moment the page is drawn, as a timestamp.
	 * @return array{ends: int[], previous: int}
	 */
	public static function get_recurring_ends( array $attributes, int $now ): array {
		$recurring = self::get_recurring( $attributes );
		$ends      = array();
		$previous  = 0;

		if ( ! $recurring['days'] ) {
			return array(
				'ends'     => array(),
				'previous' => 0,
			);
		}

		$today = ( new DateTimeImmutable( '@' . $now ) )->setTimezone( wp_timezone() );

		$found = 0;

		for ( $offset = -7; $found < self::RECURRING_ENDS && $offset < 400; $offset++ ) {
			$day = $today->modify( ( $offset >= 0 ? '+' : '' ) . $offset . ' days' )->setTime( $recurring['hour'], $recurring['minute'] );

			if ( ! in_array( (int) $day->format( 'w' ), $recurring['days'], true ) ) {
				continue;
			}

			if ( $day->getTimestamp() > $now ) {
				$ends[] = $day->getTimestamp();
				++$found;
			} else {
				$previous = $day->getTimestamp();
			}
		}

		return array(
			'ends'     => $ends,
			'previous' => $previous ? $previous : $now - DAY_IN_SECONDS,
		);
	}

	/**
	 * Why the product of the block has no sale to count, said to the editor.
	 *
	 * @param string $reason The reason ProductHero::get_sale_end() gives.
	 * @return string
	 */
	private static function get_sale_notice( string $reason ): string {
		switch ( $reason ) {
			case 'not-on-sale':
				return __( 'This product is not on sale now: on the site, the countdown is not shown.', 'definitivo-commerce-studio' );
			case 'past':
				return __( 'The sale of this product has ended: on the site, the countdown is not shown.', 'definitivo-commerce-studio' );
			case 'mixed':
				return __( 'The variations of this product end their sale at different moments, so there is no single end to count to.', 'definitivo-commerce-studio' );
			case 'many':
				return __( 'This product has too many variations for their sale dates to be read.', 'definitivo-commerce-studio' );
			default:
				return __( 'The sale of this product has no end date. Schedule it in the product, in the store, for the countdown to have what to count.', 'definitivo-commerce-studio' );
		}
	}

	/**
	 * What happens when the count ends.
	 *
	 * A count that repeats never ends: it starts again. A redirect needs an
	 * address, and without one the block is hidden instead.
	 *
	 * @param array  $attributes Block attributes.
	 * @param array  $design     Normalized design attributes.
	 * @param string $mode       What the block counts to.
	 * @return array{action: string, url: string, message: string}
	 */
	public static function get_on_end( array $attributes, array $design, string $mode ): array {
		$action  = 'recurring' === $mode ? 'zeros' : $design['onEnd'];
		$url     = is_string( $attributes['endUrl'] ?? null ) ? esc_url_raw( trim( $attributes['endUrl'] ) ) : '';
		$message = self::clean_text( $attributes['endMessage'] ?? '', 300 );

		if ( 'redirect' === $action && '' === $url ) {
			$action = 'hide';
		}

		return array(
			'action'  => $action,
			'url'     => 'redirect' === $action ? $url : '',
			'message' => '' !== $message ? $message : __( 'This offer has ended.', 'definitivo-commerce-studio' ),
		);
	}

	/**
	 * What the parts of a time are, for the units that are shown: the first
	 * one of them holds everything above it (with no days, 49 hours).
	 *
	 * @param int      $left  Seconds that are left.
	 * @param string[] $units The units shown, from the largest.
	 * @return array<string, int> Value by unit.
	 */
	public static function get_parts( int $left, array $units ): array {
		$left  = max( 0, $left );
		$parts = array();

		foreach ( $units as $unit ) {
			$parts[ $unit ] = intdiv( $left, self::UNITS[ $unit ] );
			$left          -= $parts[ $unit ] * self::UNITS[ $unit ];
		}

		return $parts;
	}

	/**
	 * How full the ring of a unit is, from 0 to 1: the part of its turn that
	 * is left. The first unit shown is measured against the whole count.
	 *
	 * @param string $unit  The unit.
	 * @param int    $value Its value.
	 * @param int    $left  Seconds that are left.
	 * @param int    $span  How long the whole count is, in seconds.
	 * @param bool   $first Whether it is the first unit shown.
	 * @return float
	 */
	public static function get_progress( string $unit, int $value, int $left, int $span, bool $first ): float {
		if ( $first ) {
			return $span > 0 ? min( 1, max( 0, $left / $span ) ) : 0;
		}

		$turn = array(
			'hours'   => 24,
			'minutes' => 60,
			'seconds' => 60,
		);

		return isset( $turn[ $unit ] ) ? min( 1, $value / $turn[ $unit ] ) : 0;
	}

	/**
	 * Classes of the block.
	 *
	 * @param array  $design    Normalized design attributes.
	 * @param bool   $has_text  Whether the block has a heading or a button around the count.
	 * @param bool   $is_ended  Whether the count has ended when the page is drawn.
	 * @param string $on_end    What happens when it ends.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, bool $has_text, bool $is_ended, string $on_end ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . 'layout-' . $design['layoutName'],
			$modifier . 'separator-' . $design['separator'],
			$modifier . 'ring-' . $design['ringWidth'],
			$modifier . 'unit-labels-' . ( $design['showUnitLabels'] ? $design['unitLabelPlace'] : 'none' ),
		);

		if ( $design['timerOnly'] ) {
			$classes[] = $modifier . 'piece';
		} elseif ( $has_text && 'side' === $design['timerPlace'] ) {
			$classes[] = $modifier . 'timer-at-side';
		}

		if ( $is_ended ) {
			$classes[] = 'is-ended';
			$classes[] = 'is-ended-' . $on_end;
		}

		if ( $design['unitShadow'] ) {
			$classes[] = $modifier . 'unit-shadow';
		}

		if ( $design['hasBackdrop'] ) {
			$classes[] = $modifier . 'has-backdrop';
		}

		if ( Scheme::is_dark( $design ) ) {
			$classes[] = $modifier . 'scheme-dark';
		}

		if ( $design['blockWidth'] > 0 ) {
			$classes[] = $modifier . 'block-capped';
		} elseif ( $design['blockRadius'] > 0 ) {
			$classes[] = $modifier . 'block-rounded';
		}

		if ( $design['contentWidth'] > 0 ) {
			$classes[] = $modifier . 'content-capped';
		}

		if ( 'plain' === $design['labelStyle'] ) {
			$classes[] = $modifier . 'label-plain';
		}

		if ( $design['titleUppercase'] ) {
			$classes[] = $modifier . 'title-uppercase';
		}

		foreach ( array( 'titleWeight', 'numberWeight', 'buttonSize', 'buttonRadius', 'surfaceColor' ) as $name ) {
			if ( '' !== $design[ $name ] ) {
				$classes[] = $modifier . 'has-' . strtolower( (string) preg_replace( '/([A-Z])/', '-$1', $name ) );
			}
		}

		foreach ( self::ALIGNS as $name => $element ) {
			$classes[] = $modifier . $element . '-' . $design[ $name ];
		}

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its colors, its sizes and its widths.
	 *
	 * @param array $design  Normalized design attributes.
	 * @param int   $longest Length of the longest word of the title, in characters.
	 * @return string
	 */
	private static function get_wrapper_style( array $design, int $longest = 0 ): string {
		$variables = array_merge(
			Design::variables( $design, self::COLORS ),
			Design::variables(
				$design,
				array_map(
					static function ( $size ) {
						return $size[0];
					},
					self::SIZES
				)
			)
		);
		$theme     = Scheme::get_theme( $design );

		$variables['--wpdefcs-countdown-paper'] = $theme['paper'];

		if ( $longest > 0 ) {
			$variables['--wpdefcs-countdown-longest'] = (string) $longest;
		}

		foreach ( array( 'titleWeight', 'numberWeight' ) as $name ) {
			if ( '' !== $design[ $name ] ) {
				$variables[ '--wpdefcs-countdown-' . ( 'titleWeight' === $name ? 'title' : 'number' ) . '-weight' ] = $design[ $name ];
			}
		}

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-countdown-ink'] = $theme['ink'];
		}

		if ( '' === $design['accentColor'] ) {
			$variables['--wpdefcs-countdown-accent'] = Scheme::get_accent( $design );
		}

		if ( ! $design['timerOnly'] ) {
			if ( $design['blockWidth'] > 0 ) {
				$variables['--wpdefcs-countdown-block-width'] = $design['blockWidth'] . 'px';

				if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
					$variables['--wpdefcs-countdown-block-radius'] = $design['blockRadius'] . 'px';
				}
			} elseif ( $design['blockRadius'] > 0 ) {
				$variables['--wpdefcs-countdown-block-radius'] = $design['blockRadius'] . 'px';
			}

			if ( $design['contentWidth'] > 0 ) {
				$variables['--wpdefcs-countdown-content-width'] = $design['contentWidth'] . 'px';
			}
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables + $design['backdrop'] + $design['spacing'] );
	}

	/**
	 * How many characters the longest word of the title has.
	 *
	 * @param array $attributes Block attributes.
	 * @return int 0 for a block with no title.
	 */
	public static function get_longest_word( array $attributes ): int {
		$heading = (array) ( $attributes['heading'] ?? array() );

		return Words::longest( self::clean_text( $heading['text'] ?? '' ) );
	}

	/**
	 * What the editor is told in the place of a count that has nothing to count.
	 *
	 * @param string $text The notice.
	 * @return string
	 */
	private static function render_notice( string $text ): string {
		return sprintf( '<div class="%1$s__notice"><p>%2$s</p></div>', self::ROOT, esc_html( $text ) );
	}

	/**
	 * The heading of the block: a label, the title and a text, each one
	 * unless it is turned off.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $design     Normalized design attributes.
	 * @return string
	 */
	private static function render_header( array $attributes, array $design ): string {
		$label   = (array) ( $attributes['label'] ?? array() );
		$heading = (array) ( $attributes['heading'] ?? array() );
		$html    = '';
		$text    = self::clean_text( $label['text'] ?? '', self::MAX_SHORT_TEXT );

		if ( ( ! isset( $label['show'] ) || $label['show'] ) && '' !== $text ) {
			$html .= sprintf(
				'<p class="%1$s__label">%2$s<span>%3$s</span></p>',
				self::ROOT,
				Icons::render( $label['icon'] ?? '', self::ROOT . '__label-icon' ),
				esc_html( $text )
			);
		}

		$title = $design['showTitle'] ? self::clean_text( $heading['text'] ?? '' ) : '';

		if ( '' !== $title ) {
			$level = absint( $heading['level'] ?? 2 );
			$html .= sprintf(
				'<h%1$d class="%2$s__title">%3$s</h%1$d>',
				$level >= 1 && $level <= 6 ? $level : 2,
				self::ROOT,
				self::highlight( $title, self::clean_text( $heading['highlight'] ?? '' ) )
			);
		}

		$description = $design['showDescription'] ? self::clean_text( $attributes['description'] ?? '' ) : '';

		if ( '' !== $description ) {
			$html .= sprintf( '<p class="%1$s__description">%2$s</p>', self::ROOT, esc_html( $description ) );
		}

		return '' !== $html ? sprintf( '<div class="%1$s__header">%2$s</div>', self::ROOT, $html ) : '';
	}

	/**
	 * The title with the words to highlight marked, the first time they are
	 * in it, whatever their case.
	 *
	 * @param string $title     The title.
	 * @param string $highlight The words to mark.
	 * @return string Escaped HTML.
	 */
	private static function highlight( string $title, string $highlight ): string {
		$at = '' !== $highlight ? mb_stripos( $title, $highlight ) : false;

		if ( false === $at ) {
			return esc_html( $title );
		}

		$length = mb_strlen( $highlight );

		return esc_html( mb_substr( $title, 0, $at ) )
			. sprintf( '<em class="%1$s__highlight">%2$s</em>', self::ROOT, esc_html( mb_substr( $title, $at, $length ) ) )
			. esc_html( mb_substr( $title, $at + $length ) );
	}

	/**
	 * The button under the count, which needs a text and an address.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private static function render_button( array $attributes ): string {
		$button = (array) ( $attributes['button'] ?? array() );
		$text   = self::clean_text( $button['text'] ?? '', self::MAX_SHORT_TEXT );
		$url    = is_string( $button['url'] ?? null ) ? esc_url( $button['url'] ) : '';

		if ( '' === $text || '' === $url ) {
			return '';
		}

		return sprintf(
			'<div class="%1$s__actions"><div class="wp-block-button %1$s__action"><a class="wp-block-button__link wp-element-button %1$s__button" href="%2$s"%3$s><span>%4$s</span>%5$s</a></div></div>',
			self::ROOT,
			$url,
			! empty( $button['opensInNewTab'] ) ? ' target="_blank" rel="noopener"' : '',
			esc_html( $text ),
			Icons::render( $button['icon'] ?? '', self::ROOT . '__button-icon' )
		);
	}

	/**
	 * The count: the sentence that says when it ends, its units, the bar and
	 * the message of its end.
	 *
	 * The sentence is what is read without a script, and what a screen reader
	 * hears with one (the numbers are hidden from it: they change every
	 * second).
	 *
	 * @param array    $attributes Block attributes.
	 * @param array    $design     Normalized design attributes.
	 * @param array    $count      What the block counts to.
	 * @param string[] $units      The units shown.
	 * @param array    $on_end     What happens when the count ends.
	 * @param int      $left       Seconds that are left when the page is drawn.
	 * @param bool     $is_ended   Whether the count has ended.
	 * @param bool     $is_preview Whether it is drawn for the editor.
	 * @return string
	 */
	private static function render_timer( array $attributes, array $design, array $count, array $units, array $on_end, int $left, bool $is_ended, bool $is_preview ): string {
		$parts  = self::get_parts( $left, $units );
		$labels = self::get_unit_labels( $attributes );
		$html   = '';

		foreach ( $units as $index => $unit ) {
			$value    = $parts[ $unit ];
			$progress = self::get_progress( $unit, $value, $left, $count['span'], 0 === $index );

			if ( $index > 0 && 'none' !== $design['separator'] ) {
				$html .= sprintf( '<span class="%1$s__separator">%2$s</span>', self::ROOT, 'colon' === $design['separator'] ? ':' : '' );
			}

			$html .= sprintf(
				'<div class="%1$s__unit %1$s__unit--%2$s" data-unit="%2$s" style="--wpdefcs-countdown-progress:%3$s">%4$s<span class="%1$s__number"><span class="%1$s__value">%5$s</span></span>%6$s</div>',
				self::ROOT,
				esc_attr( $unit ),
				esc_attr( Design::decimal( $progress, 0, 1 ) ),
				'rings' === $design['layoutName'] ? self::render_ring() : '',
				esc_html( self::format_value( $value, $design['leadingZeros'] ) ),
				$design['showUnitLabels'] ? sprintf( '<span class="%1$s__unit-label">%2$s</span>', self::ROOT, esc_html( $labels[ $unit ] ) ) : ''
			);
		}

		$bar = 'bar' === $design['layoutName']
			? sprintf(
				'<div class="%1$s__bar" style="--wpdefcs-countdown-progress:%2$s"><span class="%1$s__bar-fill"></span></div>',
				self::ROOT,
				esc_attr( Design::decimal( $count['span'] > 0 ? min( 1, $left / $count['span'] ) : 0, 0, 1 ) )
			)
			: '';

		$config = array(
			'mode'    => $count['mode'],
			'end'     => $count['end'],
			'ends'    => $count['ends'],
			'span'    => $count['span'],
			'units'   => $units,
			'zeros'   => $design['leadingZeros'],
			'onEnd'   => $on_end['action'],
			'url'     => $on_end['url'],
			'urgent'  => Design::number( $attributes['urgentMinutes'] ?? null, 0, 0, 1440 ),
			'minutes' => $count['minutes'],
			'restart' => 'visit' === $design['visitorRestart'],
			'key'     => 'visitor' === $count['mode'] ? self::get_visitor_key( $attributes, $count['minutes'] ) : '',
			'words'   => array(
				/* translators: {time}: the time that is left, such as "2 days and 5 hours". Keep {time} as it is. */
				'sentence' => __( 'Ends in {time}.', 'definitivo-commerce-studio' ),
				'less'     => __( 'less than a minute', 'definitivo-commerce-studio' ),
			),
		);

		return sprintf(
			'<div class="%1$s__timer"%2$s><p class="%1$s__sentence">%3$s</p><div class="%1$s__units" aria-hidden="true">%4$s</div>%5$s<p class="%1$s__message"%6$s>%7$s</p></div>',
			self::ROOT,
			// The editor shows the count as the server drew it: nothing ticks there.
			$is_preview ? '' : sprintf( ' data-wpdefcs-countdown="%s"', esc_attr( (string) wp_json_encode( $config ) ) ),
			esc_html( $is_ended ? $on_end['message'] : self::get_sentence( $attributes, $count ) ),
			$html,
			$bar,
			$is_ended && 'message' === $on_end['action'] ? '' : ' hidden',
			esc_html( $on_end['message'] )
		);
	}

	/**
	 * The ring of a unit: its track and the part that is left.
	 *
	 * @return string
	 */
	private static function render_ring(): string {
		return sprintf(
			'<svg class="%1$s__ring" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle class="%1$s__ring-track" cx="50" cy="50" r="45" pathLength="1"/><circle class="%1$s__ring-fill" cx="50" cy="50" r="45" pathLength="1"/></svg>',
			self::ROOT
		);
	}

	/**
	 * A value as the block writes it: with two digits, or as it is.
	 *
	 * @param int  $value         The value.
	 * @param bool $leading_zeros Whether a value under ten takes a zero before it.
	 * @return string
	 */
	public static function format_value( int $value, bool $leading_zeros ): string {
		return $leading_zeros ? str_pad( (string) $value, 2, '0', STR_PAD_LEFT ) : (string) $value;
	}

	/**
	 * The name of each unit: the one written in the block, or the one of the
	 * language of the site.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<string, string>
	 */
	public static function get_unit_labels( array $attributes ): array {
		$written = (array) ( $attributes['unitLabels'] ?? array() );
		$labels  = array(
			'days'    => __( 'Days', 'definitivo-commerce-studio' ),
			'hours'   => __( 'Hours', 'definitivo-commerce-studio' ),
			'minutes' => __( 'Minutes', 'definitivo-commerce-studio' ),
			'seconds' => __( 'Seconds', 'definitivo-commerce-studio' ),
		);

		foreach ( $labels as $unit => $label ) {
			$text = self::clean_text( $written[ $unit ] ?? '', 24 );

			if ( '' !== $text ) {
				$labels[ $unit ] = $text;
			}
		}

		return $labels;
	}

	/**
	 * When the count ends, said in words: what is read without a script.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $count      What the block counts to.
	 * @return string
	 */
	public static function get_sentence( array $attributes, array $count ): string {
		if ( 'visitor' === $count['mode'] ) {
			return sprintf(
				/* translators: %s: a length of time, such as "15 minutes" or "2 hours". */
				__( 'This offer lasts %s from your first visit.', 'definitivo-commerce-studio' ),
				self::get_duration( $count['minutes'] )
			);
		}

		if ( 'recurring' === $count['mode'] ) {
			$recurring = self::get_recurring( $attributes );
			$time      = wp_date( (string) get_option( 'time_format' ), $count['end'] );

			if ( 7 === count( $recurring['days'] ) ) {
				/* translators: %s: a time of the day, such as "4:00 pm". */
				return sprintf( __( 'Every day until %s.', 'definitivo-commerce-studio' ), $time );
			}

			global $wp_locale;

			$names = array_map(
				static function ( int $day ) use ( $wp_locale ): string {
					return $wp_locale->get_weekday( $day );
				},
				$recurring['days']
			);

			return sprintf(
				/* translators: 1: a time of the day, such as "4:00 pm". 2: days of the week, such as "Monday, Tuesday". */
				__( 'Until %1$s on these days: %2$s.', 'definitivo-commerce-studio' ),
				$time,
				implode( ', ', $names )
			);
		}

		return sprintf(
			/* translators: 1: a date, such as "November 30, 2026". 2: a time, such as "11:59 pm". */
			__( 'Ends on %1$s at %2$s.', 'definitivo-commerce-studio' ),
			wp_date( (string) get_option( 'date_format' ), $count['end'] ),
			wp_date( (string) get_option( 'time_format' ), $count['end'] )
		);
	}

	/**
	 * A number of minutes as a length of time, in its largest whole unit.
	 *
	 * @param int $minutes The minutes.
	 * @return string
	 */
	public static function get_duration( int $minutes ): string {
		if ( $minutes >= 1440 && 0 === $minutes % 1440 ) {
			$days = intdiv( $minutes, 1440 );

			/* translators: %d: number of days. */
			return sprintf( _n( '%d day', '%d days', $days, 'definitivo-commerce-studio' ), $days );
		}

		if ( $minutes >= 60 && 0 === $minutes % 60 ) {
			$hours = intdiv( $minutes, 60 );

			/* translators: %d: number of hours. */
			return sprintf( _n( '%d hour', '%d hours', $hours, 'definitivo-commerce-studio' ), $hours );
		}

		/* translators: %d: number of minutes. */
		return sprintf( _n( '%d minute', '%d minutes', $minutes, 'definitivo-commerce-studio' ), $minutes );
	}

	/**
	 * The name the browser of a visitor keeps the end of a count under: the
	 * page, how long the count is and the name of the offer. Two counts of
	 * the same offer, on the same page, are one.
	 *
	 * @param array $attributes Block attributes.
	 * @param int   $minutes    How long the count is.
	 * @return string
	 */
	public static function get_visitor_key( array $attributes, int $minutes ): string {
		$name = self::clean_text( $attributes['offerName'] ?? '', self::MAX_SHORT_TEXT );

		// An offer with a name is the same on every page it is on.
		return 'wpdefcs-countdown-' . substr( md5( ( '' !== $name ? 'name:' . $name : 'page:' . get_the_ID() ) . '|' . $minutes ), 0, 12 );
	}

	/**
	 * A text of one line, without tags.
	 *
	 * @param mixed $value  The text.
	 * @param int   $length Longest it is, in characters; 0 is not cut.
	 * @return string
	 */
	private static function clean_text( $value, int $length = 0 ): string {
		$text = trim( sanitize_text_field( is_string( $value ) ? $value : '' ) );

		return $length > 0 ? mb_substr( $text, 0, $length ) : $text;
	}
}
