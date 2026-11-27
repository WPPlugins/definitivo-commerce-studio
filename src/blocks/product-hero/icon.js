/**
 * Product Hero icon: a wide banner with the product on one side and, on the
 * other, its name, a star of its rating and the button that buys it. Drawn on
 * the 24 × 24 grid used by WordPress block icons.
 */
const productHeroIcon = (
	<svg
		xmlns="http://www.w3.org/2000/svg"
		viewBox="0 0 24 24"
		width="24"
		height="24"
		aria-hidden="true"
		focusable="false"
	>
		<path
			d="M4 5h16a1.5 1.5 0 0 1 1.5 1.5v11A1.5 1.5 0 0 1 20 19H4a1.5 1.5 0 0 1-1.5-1.5v-11A1.5 1.5 0 0 1 4 5Zm0 1.5v11h16v-11H4Z"
			fillRule="evenodd"
		/>
		<rect x="5.5" y="8" width="5" height="8" rx="1" />
		<rect x="12.5" y="8" width="6" height="1.5" rx="0.75" />
		<path d="m13.9 10.4.55 1.1 1.2.18-.87.85.2 1.2-1.08-.57-1.08.57.2-1.2-.87-.85 1.2-.18.55-1.1Z" />
		<rect x="12.5" y="14.25" width="6" height="2.25" rx="1.125" />
	</svg>
);

export default productHeroIcon;
