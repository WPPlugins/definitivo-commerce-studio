<?php
/**
 * Server-side rendering for the Comparison Table block.
 *
 * @package WPDefCommerceStudio
 */

namespace WPDef\CommerceStudio\Blocks;

use WPDef\CommerceStudio\Design\Backdrop;
use WPDef\CommerceStudio\Design\BlockWidth;
use WPDef\CommerceStudio\Design\CssValue;
use WPDef\CommerceStudio\Design\Design;
use WPDef\CommerceStudio\Design\Scheme;
use WPDef\CommerceStudio\Design\Spacing;
use WPDef\CommerceStudio\EditorPreview;
use WPDef\CommerceStudio\Fonts;
use WPDef\CommerceStudio\Icons;

defined( 'ABSPATH' ) || exit;

/**
 * Renders wpdefcs/comparison: a heading (a label, a title and a text) over a
 * table that compares what is sold with the alternatives, feature by feature,
 * and a button under it.
 *
 * The table has a column with the names of the features and up to four
 * columns to compare; one of them may be the featured one, drawn in the accent
 * with a badge. Each cell has a text and a mark (a check or a cross). Everything
 * is written in the sidebar. A column with no name and a row with no name are
 * left out, and a block with nothing at all is not there.
 *
 * It is a table for a screen reader as well: a caption, the names of the
 * columns and of the rows as headers, and the marks said in words when a cell
 * has no text. On a narrow screen each feature is a line of its own over its
 * values (side by side for two columns, one under the other, each with the
 * name of its column, for three or four), with the roles of the table kept.
 */
final class Comparison {

	/**
	 * Block name.
	 */
	const NAME = 'wpdefcs/comparison';

	/**
	 * Root class of the block's markup.
	 */
	const ROOT = 'wpdefcs-comparison';

	/**
	 * The elements with a font of their own: the attribute and the name of the
	 * element in the classes and the variables.
	 */
	const FONTS = array( 'titleFont' => 'title' );

	/**
	 * What is shown unless the block turns it off.
	 */
	const SWITCHES = array( 'showIcons', 'showMarks', 'showLines' );

	/**
	 * The elements that have an alignment of their own, by the attribute that
	 * keeps it: [ the name its class has, the default ].
	 */
	const ALIGNS = array(
		'labelAlign'       => array( 'label', 'center' ),
		'titleAlign'       => array( 'title', 'center' ),
		'descriptionAlign' => array( 'description', 'center' ),
		'cellAlign'        => array( 'cells', 'start' ),
		'buttonAlign'      => array( 'button', 'center' ),
	);

	const ALIGN_CHOICES = array( 'start', 'center', 'end' );

	/**
	 * The sizes of each element (its text, its corners when it is a box):
	 * attribute => [ CSS variable, preset type ]. Empty keeps what the block
	 * gives it.
	 */
	const SIZES = array(
		'labelSize'       => array( '--wpdefcs-comparison-label-size', 'font-size' ),
		'titleSize'       => array( '--wpdefcs-comparison-title-size', 'font-size' ),
		'descriptionSize' => array( '--wpdefcs-comparison-description-size', 'font-size' ),
		'headSize'        => array( '--wpdefcs-comparison-head-size', 'font-size' ),
		'featureSize'     => array( '--wpdefcs-comparison-feature-size', 'font-size' ),
		'cellSize'        => array( '--wpdefcs-comparison-cell-size', 'font-size' ),
		'badgeSize'       => array( '--wpdefcs-comparison-badge-size', 'font-size' ),
		'buttonSize'      => array( '--wpdefcs-comparison-button-size', 'font-size' ),
		'labelRadius'     => array( '--wpdefcs-comparison-label-radius', 'border-radius' ),
		'tableRadius'     => array( '--wpdefcs-comparison-table-radius', 'border-radius' ),
		'badgeRadius'     => array( '--wpdefcs-comparison-badge-radius', 'border-radius' ),
		'buttonRadius'    => array( '--wpdefcs-comparison-button-radius', 'border-radius' ),
	);

	/**
	 * Colors chosen in the block: attribute => CSS variable. Empty follows the
	 * theme.
	 */
	const COLORS = array(
		'accentColor'             => '--wpdefcs-comparison-accent',
		'surfaceColor'            => '--wpdefcs-comparison-surface',
		'inkColor'                => '--wpdefcs-comparison-ink',
		// The colors of each element, which win over the three above.
		'labelColor'              => '--wpdefcs-comparison-label-color',
		'labelBackgroundColor'    => '--wpdefcs-comparison-label-bg',
		'titleColor'              => '--wpdefcs-comparison-title-color',
		'highlightColor'          => '--wpdefcs-comparison-highlight-color',
		'descriptionColor'        => '--wpdefcs-comparison-description-color',
		'tableBackgroundColor'    => '--wpdefcs-comparison-table-bg',
		'tableLineColor'          => '--wpdefcs-comparison-table-line',
		'headColor'               => '--wpdefcs-comparison-head-color',
		'headBackgroundColor'     => '--wpdefcs-comparison-head-bg',
		'featureColor'            => '--wpdefcs-comparison-feature-color',
		'featureIconColor'        => '--wpdefcs-comparison-feature-icon-color',
		'cellColor'               => '--wpdefcs-comparison-cell-color',
		'markYesColor'            => '--wpdefcs-comparison-yes-color',
		'markNoColor'             => '--wpdefcs-comparison-no-color',
		'featuredHeadColor'       => '--wpdefcs-comparison-featured-head-color',
		'featuredHeadBackground'  => '--wpdefcs-comparison-featured-head-bg',
		'featuredBackgroundColor' => '--wpdefcs-comparison-featured-bg',
		'featuredCellColor'       => '--wpdefcs-comparison-featured-cell-color',
		'badgeColor'              => '--wpdefcs-comparison-badge-color',
		'badgeBackgroundColor'    => '--wpdefcs-comparison-badge-bg',
		'buttonTextColor'         => '--wpdefcs-comparison-button-color',
		'buttonBackgroundColor'   => '--wpdefcs-comparison-button-bg',
	);

	/**
	 * The most columns to compare and the most features a table has.
	 */
	const MAX_COLUMNS = 4;
	const MAX_ROWS    = 20;

	/**
	 * What a cell may be marked with; none is the first.
	 */
	const MARKS = array( 'none', 'yes', 'no' );

	/**
	 * Longest short text (a label, a name, a badge), in characters. The title,
	 * the text and the cells are not cut.
	 */
	const MAX_SHORT_TEXT = 120;

	/**
	 * Render the block.
	 *
	 * @param array     $attributes Block attributes.
	 * @param bool|null $is_preview Whether this is the editor's preview; null asks the request.
	 * @return string
	 */
	public static function render( array $attributes, ?bool $is_preview = null ): string {
		$is_preview = $is_preview ?? EditorPreview::is_active();
		$design     = self::get_design( $attributes );
		$header     = self::render_header( $attributes );
		$columns    = self::get_columns( $attributes );
		$rows       = self::get_rows( $attributes, $columns );
		$table      = self::render_table( $attributes, $columns, $rows, $design );
		$button     = self::render_button( $attributes );

		// Nothing written: visitors get nothing, and the editor is told where
		// the content goes.
		if ( '' === $header && '' === $table && '' === $button ) {
			return $is_preview
				? self::render_notice( __( 'Write the title, the columns and the features of this table in the settings sidebar.', 'definitivo-commerce-studio' ) )
				: '';
		}

		// A heading with no table yet: the editor says what is missing.
		if ( '' === $table && $is_preview ) {
			$table = self::render_notice( __( 'Name the columns and add the features of the table in the settings sidebar.', 'definitivo-commerce-studio' ) );
		}

		// The root is the room of the block (always full by its alignment); the
		// panel is the block as it is seen, as wide as the owner says; the shell
		// is how wide the content is, centered in the panel.
		return sprintf(
			'<section %1$s><div class="%2$s__panel">%6$s<div class="%2$s__shell">%3$s%4$s%5$s</div></div></section>',
			get_block_wrapper_attributes(
				array(
					'class' => self::get_wrapper_classes( $design, count( $columns ) ),
					'style' => self::get_wrapper_style( $design, count( $columns ) ),
				)
			),
			self::ROOT,
			$header,
			$table,
			$button,
			Backdrop::render( $attributes, self::ROOT )
		);
	}

	/**
	 * What the server says in the editor in the place of what is missing.
	 *
	 * @param string $message The message.
	 * @return string
	 */
	private static function render_notice( string $message ): string {
		return sprintf( '<div class="%1$s__notice"><p>%2$s</p></div>', self::ROOT, esc_html( $message ) );
	}

	/**
	 * Normalize the design attributes against their allowed values.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	public static function get_design( array $attributes ): array {
		$design = array_merge(
			Design::switches( $attributes, self::SWITCHES, true ),
			Design::colors( $attributes, array_keys( self::COLORS ) ),
			Design::sizes( $attributes, self::SIZES )
		);

		foreach ( self::ALIGNS as $name => list( , $default ) ) {
			$value           = $attributes[ $name ] ?? $default;
			$design[ $name ] = in_array( $value, self::ALIGN_CHOICES, true ) ? $value : $default;
		}

		$design['colorScheme'] = Scheme::get( $attributes );
		$design['backdrop']    = Backdrop::get_variables( $attributes );
		$design['spacing']     = Spacing::get_variables( $attributes, self::ROOT );
		$design['fonts']       = Fonts::get( $attributes, self::FONTS );
		$design['hasBackdrop'] = Backdrop::get_image_id( $attributes ) > 0;
		// The soft light of the accent at the top of the block, until it is turned off.
		$design['showGlow']     = false !== ( $attributes['showGlow'] ?? true );
		$design['blockWidth']   = BlockWidth::get_block_width( $attributes['blockWidth'] ?? '' );
		$design['contentWidth'] = BlockWidth::get_content_width( $attributes['contentWidth'] ?? '' );
		$design['blockRadius']  = BlockWidth::get_radius( $attributes['blockRadius'] ?? '' );

		// The full width is square until its owner chooses a corner.
		if ( 0 === $design['blockWidth'] ) {
			$design['blockRadius'] = BlockWidth::get_full_radius( $attributes['blockRadius'] ?? '' );
		}

		return $design;
	}

	/**
	 * The columns to compare that have a name, in order, each with the place
	 * it has in the block (which is where its cells are in every row) and
	 * whether it is the featured one.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<int, array{place: int, title: string, icon: string, badge: string, badgeIcon: string, featured: bool}>
	 */
	public static function get_columns( array $attributes ): array {
		$columns  = array();
		$featured = absint( $attributes['featuredColumn'] ?? 1 );

		foreach ( array_values( (array) ( $attributes['columns'] ?? array() ) ) as $place => $column ) {
			$title = is_array( $column ) ? self::clean_text( $column['title'] ?? '', self::MAX_SHORT_TEXT ) : '';

			if ( '' === $title ) {
				continue;
			}

			$is_featured = $featured === $place + 1;

			$columns[] = array(
				'place'     => $place,
				'title'     => $title,
				'icon'      => $column['icon'] ?? '',
				'badge'     => $is_featured ? self::clean_text( $column['badge'] ?? '', self::MAX_SHORT_TEXT ) : '',
				'badgeIcon' => $column['badgeIcon'] ?? '',
				'featured'  => $is_featured,
			);

			if ( count( $columns ) >= self::MAX_COLUMNS ) {
				break;
			}
		}

		return $columns;
	}

	/**
	 * The features that have a name, in order, each with the cell it has for
	 * every column drawn.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $columns    The columns drawn (get_columns()).
	 * @return array<int, array{label: string, icon: string, cells: array<int, array{text: string, mark: string}>}>
	 */
	public static function get_rows( array $attributes, array $columns ): array {
		$rows = array();

		foreach ( (array) ( $attributes['rows'] ?? array() ) as $row ) {
			$label = is_array( $row ) ? self::clean_text( $row['label'] ?? '', self::MAX_SHORT_TEXT ) : '';

			if ( '' === $label ) {
				continue;
			}

			$stored = array_values( (array) ( $row['cells'] ?? array() ) );
			$cells  = array();

			foreach ( $columns as $column ) {
				$cell    = (array) ( $stored[ $column['place'] ] ?? array() );
				$mark    = $cell['mark'] ?? '';
				$cells[] = array(
					'text' => self::clean_text( $cell['text'] ?? '' ),
					'mark' => in_array( $mark, self::MARKS, true ) ? $mark : self::MARKS[0],
				);
			}

			$rows[] = array(
				'label' => $label,
				'icon'  => $row['icon'] ?? '',
				'cells' => $cells,
			);

			if ( count( $rows ) >= self::MAX_ROWS ) {
				break;
			}
		}

		return $rows;
	}

	/**
	 * Build the wrapper's modifier classes.
	 *
	 * @param array $design  Normalized design attributes.
	 * @param int   $columns Columns drawn.
	 * @return string
	 */
	private static function get_wrapper_classes( array $design, int $columns ): string {
		$modifier = self::ROOT . '--';
		$classes  = array(
			self::ROOT,
			$modifier . 'columns-' . $columns,
		);

		if ( $design['showLines'] ) {
			$classes[] = $modifier . 'has-lines';
		}

		if ( $design['hasBackdrop'] ) {
			$classes[] = $modifier . 'has-backdrop';
		}

		if ( ! $design['showGlow'] ) {
			$classes[] = $modifier . 'no-glow';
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

		// The size and the corners of the button are the theme's until chosen.
		foreach ( array( 'buttonSize', 'buttonRadius' ) as $name ) {
			if ( '' !== $design[ $name ] ) {
				$classes[] = $modifier . 'has-' . strtolower( preg_replace( '/([a-z])([A-Z])/', '$1-$2', $name ) );
			}
		}

		foreach ( self::ALIGNS as $name => list( $element ) ) {
			$classes[] = $modifier . $element . '-' . $design[ $name ];
		}

		return implode( ' ', array_merge( $classes, Fonts::classes( $design['fonts'], self::ROOT ) ) );
	}

	/**
	 * CSS variables of the block: its colors, its sizes and its widths.
	 *
	 * The accent, the background and the text are the theme's, or the ones of
	 * the scheme, until others are chosen. The text over the accent (the head
	 * of the featured column, the button) is white or near black, whichever
	 * reads better on it.
	 *
	 * @param array $design  Normalized design attributes.
	 * @param int   $columns Columns drawn.
	 * @return string
	 */
	private static function get_wrapper_style( array $design, int $columns ): string {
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
		$accent    = '' !== $design['accentColor'] ? $design['accentColor'] : Scheme::get_accent( $design );

		$variables['--wpdefcs-comparison-paper'] = $theme['paper'];

		if ( '' === $design['inkColor'] ) {
			$variables['--wpdefcs-comparison-ink'] = $theme['ink'];
		}

		$variables['--wpdefcs-comparison-accent']    = $accent;
		$variables['--wpdefcs-comparison-on-accent'] = About::get_on_accent( $accent );
		$variables['--wpdefcs-comparison-columns']   = (string) max( 1, $columns );

		// The text over a background chosen for the head of the featured column
		// or for the button, when no text color was chosen for it.
		if ( '' !== $design['featuredHeadBackground'] ) {
			$variables['--wpdefcs-comparison-on-featured'] = About::get_on_accent( $design['featuredHeadBackground'] );
		}

		if ( '' !== $design['buttonBackgroundColor'] ) {
			$variables['--wpdefcs-comparison-on-button'] = About::get_on_accent( $design['buttonBackgroundColor'] );
		}

		if ( $design['blockWidth'] > 0 ) {
			$variables['--wpdefcs-comparison-block-width'] = $design['blockWidth'] . 'px';

			if ( BlockWidth::RADIUS[ BlockWidth::RADIUS_DEFAULT ] !== $design['blockRadius'] ) {
				$variables['--wpdefcs-comparison-block-radius'] = $design['blockRadius'] . 'px';
			}
		} elseif ( $design['blockRadius'] > 0 ) {
			$variables['--wpdefcs-comparison-block-radius'] = $design['blockRadius'] . 'px';
		}

		if ( $design['contentWidth'] > 0 ) {
			$variables['--wpdefcs-comparison-content-width'] = $design['contentWidth'] . 'px';
		}

		$variables = array_merge( $variables, Fonts::variables( $design['fonts'], self::ROOT ) );

		return CssValue::declarations( $variables + $design['backdrop'] + $design['spacing'] );
	}

	/**
	 * The heading of the block: a label, the title and a text.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	private static function render_header( array $attributes ): string {
		$label   = (array) ( $attributes['label'] ?? array() );
		$heading = (array) ( $attributes['heading'] ?? array() );
		$html    = '';

		$text = self::clean_text( $label['text'] ?? '', self::MAX_SHORT_TEXT );

		if ( ( ! isset( $label['show'] ) || $label['show'] ) && '' !== $text ) {
			$html .= sprintf(
				'<p class="%1$s__label">%2$s<span>%3$s</span></p>',
				self::ROOT,
				Icons::render( $label['icon'] ?? '', self::ROOT . '__label-icon' ),
				esc_html( $text )
			);
		}

		$title = Design::is_shown( $attributes, 'showTitle' ) ? self::clean_text( $heading['text'] ?? '' ) : '';

		if ( '' !== $title ) {
			$level = absint( $heading['level'] ?? 2 );
			$html .= sprintf(
				'<h%1$d class="%2$s__title"%4$s>%3$s</h%1$d>',
				$level >= 1 && $level <= 6 ? $level : 2,
				self::ROOT,
				self::highlight( $title, self::clean_text( $heading['highlight'] ?? '' ) ),
				Words::get_style( $title )
			);
		}

		$description = Design::is_shown( $attributes, 'showDescription' ) ? is_string( $attributes['description'] ?? null ) ? trim( sanitize_textarea_field( $attributes['description'] ) ) : '' : '';

		if ( '' !== $description ) {
			$html .= sprintf( '<p class="%1$s__description">%2$s</p>', self::ROOT, nl2br( esc_html( $description ), false ) );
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
	 * The table: the names of the columns over a row for each feature.
	 *
	 * The elements say what they are (role) besides being the ones of a table,
	 * so that the table is still one for a screen reader on a narrow screen,
	 * where the stylesheet lays its rows out as a grid.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $columns    The columns drawn.
	 * @param array $rows       The features drawn.
	 * @param array $design     Normalized design attributes.
	 * @return string Empty when there is no column or no feature.
	 */
	private static function render_table( array $attributes, array $columns, array $rows, array $design ): string {
		if ( array() === $columns || array() === $rows ) {
			return '';
		}

		$root    = self::ROOT;
		$heading = (array) ( $attributes['heading'] ?? array() );
		$caption = self::clean_text( $heading['text'] ?? '' );
		$corner  = self::clean_text( $attributes['featuresTitle'] ?? '', self::MAX_SHORT_TEXT );
		$head    = sprintf(
			'<th scope="col" role="columnheader" class="%1$s__corner">%2$s</th>',
			$root,
			'' !== $corner ? esc_html( $corner ) : sprintf( '<span class="%1$s__reader">%2$s</span>', $root, esc_html__( 'Feature', 'definitivo-commerce-studio' ) )
		);

		foreach ( $columns as $column ) {
			$badge = '' !== $column['badge']
				? sprintf(
					'<span class="%1$s__badge">%2$s<span>%3$s</span></span>',
					$root,
					Icons::render( $column['badgeIcon'], $root . '__badge-icon' ),
					esc_html( $column['badge'] )
				)
				: '';

			$head .= sprintf(
				'<th scope="col" role="columnheader" class="%1$s__head%2$s"><span class="%1$s__head-inner">%3$s<span class="%1$s__head-name">%4$s</span>%5$s</span></th>',
				$root,
				$column['featured'] ? ' ' . $root . '__head--featured' : '',
				$design['showIcons'] ? Icons::render( $column['icon'], $root . '__head-icon' ) : '',
				esc_html( $column['title'] ),
				$badge
			);
		}

		$body = '';
		$last = count( $rows ) - 1;

		foreach ( $rows as $index => $row ) {
			$cells = '';

			foreach ( $row['cells'] as $place => $cell ) {
				$cells .= sprintf(
					'<td role="cell" class="%1$s__cell %1$s__cell--%2$s%3$s" data-column="%6$s"><span class="%1$s__cell-inner">%4$s%5$s</span></td>',
					$root,
					$cell['mark'],
					$columns[ $place ]['featured'] ? ' ' . $root . '__cell--featured' : '',
					$design['showMarks'] ? self::render_mark( $cell['mark'], '' === $cell['text'] ) : '',
					'' !== $cell['text'] ? sprintf( '<span class="%1$s__cell-text">%2$s</span>', $root, esc_html( $cell['text'] ) ) : '',
					// The name of the column, which a narrow table of three or
					// four columns shows beside each value.
					esc_attr( $columns[ $place ]['title'] )
				);
			}

			$body .= sprintf(
				'<tr role="row" class="%1$s__row%2$s"><th scope="row" role="rowheader" class="%1$s__feature"><span class="%1$s__feature-inner">%3$s<span class="%1$s__feature-name">%4$s</span></span></th>%5$s</tr>',
				$root,
				$index === $last ? ' ' . $root . '__row--last' : '',
				$design['showIcons'] ? Icons::render( $row['icon'], $root . '__feature-icon' ) : '',
				esc_html( $row['label'] ),
				$cells
			);
		}

		return sprintf(
			'<div class="%1$s__frame"><table role="table" class="%1$s__table"><caption class="%1$s__reader">%2$s</caption><thead role="rowgroup"><tr role="row" class="%1$s__heads">%3$s</tr></thead><tbody role="rowgroup">%4$s</tbody></table></div>',
			$root,
			esc_html( '' !== $caption ? $caption : __( 'Comparison', 'definitivo-commerce-studio' ) ),
			$head,
			$body
		);
	}

	/**
	 * The mark of a cell: a check or a cross, which is decoration beside the
	 * text of the cell, and is said in words when the cell has no text.
	 *
	 * @param string $mark     One of MARKS.
	 * @param bool   $is_alone Whether the cell has no text.
	 * @return string
	 */
	private static function render_mark( string $mark, bool $is_alone ): string {
		if ( 'none' === $mark ) {
			return '';
		}

		$paths = array(
			'yes' => '<circle cx="12" cy="12" r="10" fill="currentColor"/><path d="m7.5 12.4 3 3 6-6.3" fill="none" stroke="var(--wpdefcs-comparison-mark-ink, #fff)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>',
			'no'  => '<circle cx="12" cy="12" r="10" fill="currentColor"/><path d="m8.6 8.6 6.8 6.8m0-6.8-6.8 6.8" fill="none" stroke="var(--wpdefcs-comparison-mark-ink, #fff)" stroke-width="2.2" stroke-linecap="round"/>',
		);

		$words = 'yes' === $mark ? __( 'Yes', 'definitivo-commerce-studio' ) : __( 'No', 'definitivo-commerce-studio' );

		return sprintf(
			'<svg class="%1$s__mark %1$s__mark--%2$s" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" aria-hidden="true" focusable="false">%3$s</svg>%4$s',
			self::ROOT,
			$mark,
			$paths[ $mark ],
			$is_alone ? sprintf( '<span class="%1$s__reader">%2$s</span>', self::ROOT, esc_html( $words ) ) : ''
		);
	}

	/**
	 * The button under the table: a link with the markup of the core Button
	 * block, so the theme gives it its shape and type.
	 *
	 * @param array $attributes Block attributes.
	 * @return string Empty when it is off, or has no text or no address.
	 */
	private static function render_button( array $attributes ): string {
		$button = (array) ( $attributes['button'] ?? array() );
		$text   = self::clean_text( $button['text'] ?? '', self::MAX_SHORT_TEXT );
		$url    = esc_url( is_string( $button['url'] ?? null ) ? $button['url'] : '' );

		if ( ( isset( $button['show'] ) && ! $button['show'] ) || '' === $text || '' === $url ) {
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
	 * Plain text from a stored value: no markup and no line breaks.
	 *
	 * @param mixed $value  Stored value.
	 * @param int   $length The most characters kept; 0 keeps all.
	 * @return string
	 */
	private static function clean_text( $value, int $length = 0 ): string {
		$text = trim( sanitize_text_field( is_string( $value ) ? $value : '' ) );

		return $length > 0 ? mb_substr( $text, 0, $length ) : $text;
	}
}
