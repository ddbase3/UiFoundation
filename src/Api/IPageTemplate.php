<?php declare(strict_types=1);

namespace Base3\UiFoundation\Api;

use Base3\CoreFoundation\Api\IDisplay;

/** Shared UI contract for a class-defined page layout, independent of the page source. */
interface IPageTemplate extends IDisplay {

	/**
	 * Declares the supported slots of this template.
	 * The mapping must be stable across requests. Each key is a unique lowercase slot name.
	 * Every value has type 'navigation' or 'content'; additional UI metadata may be supplied.
	 * A CMS consumer must reject assignments to undeclared slots.
	 * @return array<string,array{type:string}> Slot definitions
	 * @throws \LogicException When a template implementation is invalid
	 * @sideeffect None
	 */
	public function getSlots(): array;
}
