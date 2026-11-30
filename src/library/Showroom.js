/**
 * What the screen of the dashboard presents besides the landing pages: the
 * sections, which are parts of a page, and the blocks of the plugin. Nothing
 * here is used from the screen: both are found in the editor, and the screen
 * says where.
 */
import { Button } from '@wordpress/components';
import { __, _n, sprintf } from '@wordpress/i18n';

import { getBlockIcon } from './block-icons';
import { CatalogNotice, PaidBadge, Preview } from './Library';
import { getSettings } from './patterns';

/**
 * The sections: a picture, the name and what each one is.
 *
 * @return {Object} The gallery.
 */
export function SectionGallery() {
	const { sections = [], proUrl } = getSettings();
	const hasLocked = sections.some( ( section ) => section.isLocked );

	return (
		<div className="wpdefcs-library__list wpdefcs-library__showroom">
			<div className="wpdefcs-library__intro">
				<div>
					<h2 className="wpdefcs-library__intro-title">
						{ __( 'Sections', 'definitivo-commerce-studio' ) }
					</h2>
					<p>
						{ __(
							'A section is a part of a page, ready to be placed among the others. In the editor of a page, open the inserter, choose “Patterns” and look for “Definitivo Commerce Studio”.',
							'definitivo-commerce-studio'
						) }
					</p>
				</div>
				{ hasLocked && proUrl && (
					<Button
						variant="primary"
						href={ proUrl }
						target="_blank"
						rel="noreferrer"
					>
						{ __(
							'Get Commerce Studio Pro',
							'definitivo-commerce-studio'
						) }
					</Button>
				) }
			</div>
			<p className="wpdefcs-library__count" role="status">
				{ sprintf(
					/* translators: %d: number of sections. */
					_n(
						'%d section',
						'%d sections',
						sections.length,
						'definitivo-commerce-studio'
					),
					sections.length
				) }
			</p>
			<ul className="wpdefcs-library__grid wpdefcs-library__grid--sections">
				{ sections.map( ( section ) => (
					<li key={ section.slug } className="wpdefcs-library__item">
						<div className="wpdefcs-library__card wpdefcs-library__card--still">
							<span
								className={
									section.image
										? 'wpdefcs-library__thumb wpdefcs-library__thumb--whole'
										: 'wpdefcs-library__thumb wpdefcs-library__thumb--section'
								}
							>
								<Preview
									page={ section }
									isThumb
									asPicture={ !! section.image }
								/>
							</span>
							<span className="wpdefcs-library__name">
								{ section.title }
								{ section.isPaid && <PaidBadge /> }
							</span>
							{ section.description && (
								<span className="wpdefcs-library__about">
									{ section.description }
								</span>
							) }
						</div>
					</li>
				) ) }
			</ul>
			<CatalogNotice />
		</div>
	);
}

/**
 * The blocks: the drawing, the name and what each one does.
 *
 * @return {Object} The list.
 */
export function BlockList() {
	const { blocks = [] } = getSettings();

	return (
		<div className="wpdefcs-library__list wpdefcs-library__showroom">
			<div className="wpdefcs-library__intro">
				<div>
					<h2 className="wpdefcs-library__intro-title">
						{ __( 'Blocks', 'definitivo-commerce-studio' ) }
					</h2>
					<p>
						{ __(
							'Every landing page and section is made of these blocks, and every one of them is free. In the editor of a page, open the inserter and look for the “Definitivo Commerce Studio” category, or type the name of a block.',
							'definitivo-commerce-studio'
						) }
					</p>
				</div>
			</div>
			<p className="wpdefcs-library__count" role="status">
				{ sprintf(
					/* translators: %d: number of blocks. */
					_n(
						'%d block',
						'%d blocks',
						blocks.length,
						'definitivo-commerce-studio'
					),
					blocks.length
				) }
			</p>
			<ul className="wpdefcs-library__blocks">
				{ blocks.map( ( block ) => (
					<li key={ block.name } className="wpdefcs-library__block">
						<span
							className="wpdefcs-library__block-icon"
							aria-hidden="true"
						>
							{ getBlockIcon( block.name ) }
						</span>
						<span className="wpdefcs-library__block-text">
							<strong>{ block.title }</strong>
							<span>{ block.description }</span>
						</span>
					</li>
				) ) }
			</ul>
		</div>
	);
}
